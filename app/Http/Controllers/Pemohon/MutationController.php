<?php

namespace App\Http\Controllers\Pemohon;

use App\Contracts\PaymentGatewayInterface;
use App\Enums\MutationStatus;
use App\Exceptions\WorkflowConflictException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pemohon\StoreMutationRequest;
use App\Models\MutationDocument;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\Vehicle;
use App\Services\MutationWorkflowService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class MutationController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        private readonly MutationWorkflowService $workflowService,
        private readonly PaymentGatewayInterface $paymentGateway,
    ) {}

    public function index(Request $request): View
    {
        $mutations = MutationRequest::query()
            ->with(['vehicle', 'originOffice', 'helperOffice', 'destOffice'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $stats = [
            'total' => $mutations->count(),
            'active' => $mutations->filter(fn (MutationRequest $item): bool => MutationStatus::from($item->status)->isActive())->count(),
            'urgent' => $mutations->whereIn('status', [
                MutationStatus::REVISION_NEEDED->value,
                MutationStatus::AWAITING_PAYMENT->value,
            ])->count(),
            'completed' => $mutations->where('status', MutationStatus::COMPLETED->value)->count(),
        ];

        return view('pemohon.dashboard', compact('mutations', 'stats'));
    }

    public function create(): View
    {
        $offices = SamsatOffice::query()
            ->orderBy('province')
            ->orderBy('name')
            ->get(['id', 'office_code', 'name', 'province', 'city']);

        $tariffs = [
            'roda_2_3' => $this->paymentGateway->calculatePnbp('roda_2_3'),
            'roda_4_plus' => $this->paymentGateway->calculatePnbp('roda_4_plus'),
        ];

        return view('pemohon.create', compact('offices', 'tariffs'));
    }

    public function show(string $code): View
    {
        $mutationRequest = MutationRequest::query()
            ->with(['vehicle', 'originOffice', 'helperOffice', 'destOffice', 'documents.verifier', 'logs.actor'])
            ->where('tracking_code', $code)
            ->firstOrFail();

        $this->authorize('view', $mutationRequest);

        $pnbpBreakdown = $this->paymentGateway->calculatePnbp($mutationRequest->vehicle->vehicle_category);

        return view('pemohon.show', compact('mutationRequest', 'pnbpBreakdown'));
    }

    public function store(StoreMutationRequest $request): RedirectResponse
    {
        $trackingCode = sprintf('MUT-%s-%s', now()->format('Y'), strtoupper(Str::random(5)));
        $pnbp = $this->paymentGateway->calculatePnbp($request->string('vehicle_category')->toString());

        $docTypes = ['ktp', 'stnk', 'bpkb'];
        if ($request->input('mutation_type') === 'balik_nama' || $request->hasFile('kuitansi')) {
            $docTypes[] = 'kuitansi';
        }

        $storedPaths = [];
        foreach ($docTypes as $type) {
            if ($request->hasFile($type)) {
                $storedPaths[$type] = $request->file($type)->store("documents/{$trackingCode}", 'local');
            }
        }

        try {
            $mutationRequest = DB::transaction(function () use ($request, $trackingCode, $pnbp, $storedPaths): MutationRequest {
                $vehicle = Vehicle::create([
                    'user_id' => $request->user()->id,
                    'plate_number' => strtoupper(trim($request->string('plate_number')->toString())),
                    'vehicle_category' => $request->string('vehicle_category')->toString(),
                    'brand_model' => $request->string('brand_model')->toString(),
                    'manufacture_year' => (int) $request->input('manufacture_year'),
                    'color' => $request->string('color')->toString(),
                    'chassis_no' => strtoupper(trim($request->string('chassis_no')->toString())),
                    'engine_no' => strtoupper(trim($request->string('engine_no')->toString())),
                    'registered_owner_name' => $request->string('registered_owner_name')->toString(),
                ]);

                $mutation = MutationRequest::create([
                    'tracking_code' => $trackingCode,
                    'user_id' => $request->user()->id,
                    'vehicle_id' => $vehicle->id,
                    'mutation_type' => $request->string('mutation_type')->toString(),
                    'origin_office_id' => (int) $request->input('origin_office_id'),
                    'helper_office_id' => (int) $request->input('helper_office_id'),
                    'dest_office_id' => (int) $request->input('dest_office_id'),
                    'status' => MutationStatus::PENDING_DOC_CHECK->value,
                    'pnbp_total' => $pnbp['total'],
                    'sla_deadline' => now()->addHours(24),
                ]);

                foreach ($storedPaths as $type => $path) {
                    MutationDocument::create([
                        'mutation_request_id' => $mutation->id,
                        'doc_type' => $type,
                        'file_path' => $path,
                        'status' => 'pending',
                    ]);
                }

                $this->workflowService->logInitialSubmission($mutation, $request->user());

                return $mutation;
            });
        } catch (Throwable $e) {
            foreach ($storedPaths as $path) {
                Storage::disk('local')->delete($path);
            }
            throw $e;
        }

        return redirect()
            ->route('pemohon.dashboard')
            ->with('success', "Pengajuan mutasi {$mutationRequest->tracking_code} berhasil dikirim.");
    }

    public function reviseDocument(Request $request, string $code, int $docId): RedirectResponse
    {
        $mutationRequest = MutationRequest::query()
            ->where('tracking_code', $code)
            ->firstOrFail();

        if ((int) $mutationRequest->user_id !== (int) $request->user()->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk pengajuan ini.');
        }

        $document = MutationDocument::query()
            ->where('mutation_request_id', $mutationRequest->id)
            ->findOrFail($docId);

        if ($document->status === 'approved') {
            abort(409, 'Dokumen yang sudah disetujui tidak dapat diubah.');
        }

        if ($mutationRequest->status !== MutationStatus::REVISION_NEEDED->value) {
            abort(409, 'Pengajuan tidak berada pada tahap revisi dokumen.');
        }

        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $oldPath = $document->file_path;
        $newPath = $request->file('file')->store("documents/{$mutationRequest->tracking_code}", 'local');

        try {
            DB::transaction(function () use ($mutationRequest, $document, $newPath, $request): void {
                $document->update([
                    'file_path' => $newPath,
                    'status' => 'pending',
                    'review_notes' => null,
                    'verified_by' => null,
                ]);

                $stillRejected = MutationDocument::query()
                    ->where('mutation_request_id', $mutationRequest->id)
                    ->where('status', 'rejected')
                    ->exists();

                if (! $stillRejected) {
                    $this->workflowService->transition(
                        $mutationRequest,
                        MutationStatus::PENDING_DOC_CHECK,
                        $request->user(),
                        'Revisi Dokumen Diunggah Ulang',
                        'Pemohon telah mengunggah ulang seluruh berkas yang ditolak. Menunggu verifikasi ulang Samsat Asal.',
                        MutationStatus::REVISION_NEEDED,
                    );
                }
            });
        } catch (WorkflowConflictException $e) {
            Storage::disk('local')->delete($newPath);

            return back()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            Storage::disk('local')->delete($newPath);
            throw $e;
        }

        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return back()->with('success', 'Dokumen revisi berhasil diunggah.');
    }

    public function submitPayment(Request $request, string $code): RedirectResponse
    {
        $mutationRequest = MutationRequest::query()
            ->where('tracking_code', $code)
            ->firstOrFail();

        if ((int) $mutationRequest->user_id !== (int) $request->user()->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk pengajuan ini.');
        }

        if ($mutationRequest->status !== MutationStatus::AWAITING_PAYMENT->value) {
            abort(409, 'Pengajuan tidak berada pada tahap menunggu pembayaran.');
        }

        $request->validate([
            'bukti_bayar' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $storedPath = $request->file('bukti_bayar')->store("documents/{$mutationRequest->tracking_code}", 'local');

        try {
            $this->workflowService->transition(
                $mutationRequest,
                MutationStatus::PAYMENT_VERIFICATION,
                $request->user(),
                'Bukti Pembayaran PNBP Diunggah',
                'Pemohon mengunggah bukti pembayaran Virtual Account (VA) terpadu dan menunggu verifikasi Samsat Tujuan.',
                MutationStatus::AWAITING_PAYMENT,
                [],
                function (MutationRequest $locked) use ($storedPath): void {
                    MutationDocument::create([
                        'mutation_request_id' => $locked->id,
                        'doc_type' => 'bukti_bayar',
                        'file_path' => $storedPath,
                        'status' => 'pending',
                    ]);
                },
            );
        } catch (WorkflowConflictException $e) {
            Storage::disk('local')->delete($storedPath);

            return back()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            Storage::disk('local')->delete($storedPath);
            throw $e;
        }

        return back()->with('success', 'Bukti pembayaran berhasil diunggah dan sedang diverifikasi Samsat Tujuan.');
    }
}
