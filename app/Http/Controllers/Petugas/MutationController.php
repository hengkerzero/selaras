<?php

namespace App\Http\Controllers\Petugas;

use App\Contracts\PaymentGatewayInterface;
use App\Enums\MutationStatus;
use App\Exceptions\WorkflowConflictException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Petugas\CheckPhysicalRequest;
use App\Http\Requests\Petugas\CompleteMutationRequest;
use App\Http\Requests\Petugas\RejectMutationRequest;
use App\Http\Requests\Petugas\ReviewDocumentsRequest;
use App\Models\MutationDocument;
use App\Models\MutationRequest;
use App\Services\MutationWorkflowService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class MutationController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        private readonly MutationWorkflowService $workflowService,
    ) {}

    public function show(string $code, PaymentGatewayInterface $paymentGateway): View
    {
        $mutationRequest = MutationRequest::query()
            ->with(['user', 'vehicle', 'originOffice', 'helperOffice', 'destOffice', 'documents.verifier', 'logs.actor'])
            ->where('tracking_code', $code)
            ->firstOrFail();

        $this->authorize('view', $mutationRequest);

        $pnbpBreakdown = $paymentGateway->calculatePnbp($mutationRequest->vehicle->vehicle_category);

        return view('petugas.show', compact('mutationRequest', 'pnbpBreakdown'));
    }

    public function reviewDocuments(ReviewDocumentsRequest $request, string $code): RedirectResponse
    {
        $mutationRequest = MutationRequest::query()
            ->with('documents')
            ->where('tracking_code', $code)
            ->firstOrFail();

        $this->authorize('reviewDocuments', $mutationRequest);

        $decisions = (array) $request->input('decisions', []);
        $notes = (array) $request->input('notes', []);
        $reviewableDocs = $mutationRequest->documents->filter(
            fn (MutationDocument $doc): bool => $doc->status !== 'approved'
        );

        $missingIds = $reviewableDocs
            ->filter(fn (MutationDocument $doc): bool => ! array_key_exists($doc->id, $decisions))
            ->pluck('id');

        if ($missingIds->isNotEmpty()) {
            return back()
                ->withInput()
                ->withErrors(['decisions' => 'Semua berkas yang menunggu verifikasi wajib diberi keputusan.']);
        }

        $hasRejected = $reviewableDocs->contains(
            fn (MutationDocument $doc): bool => ($decisions[$doc->id] ?? null) === 'rejected'
        );
        $targetStatus = $hasRejected ? MutationStatus::REVISION_NEEDED : MutationStatus::AWAITING_HELPER_CHECK;

        try {
            $this->workflowService->transition(
                $mutationRequest,
                $targetStatus,
                $request->user(),
                $hasRejected ? 'Revisi Dokumen Diperlukan' : 'Berkas Awal Disetujui',
                $hasRejected
                    ? 'Sebagian berkas ditolak oleh Samsat Asal dan memerlukan unggah ulang oleh pemohon.'
                    : 'Seluruh berkas awal disetujui. Menunggu kedatangan pemohon untuk cek fisik bantuan.',
                MutationStatus::PENDING_DOC_CHECK,
                [],
                function (MutationRequest $locked) use ($decisions, $notes, $request): void {
                    foreach ($locked->documents as $doc) {
                        if ($doc->status === 'approved' || ! array_key_exists($doc->id, $decisions)) {
                            continue;
                        }
                        $decision = $decisions[$doc->id];
                        $doc->update([
                            'status' => $decision,
                            'verified_by' => $request->user()->id,
                            'review_notes' => $decision === 'rejected' ? trim((string) ($notes[$doc->id] ?? '')) : null,
                        ]);
                    }
                },
            );
        } catch (WorkflowConflictException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with(
            'success',
            $hasRejected
                ? 'Hasil review berkas disimpan. Pengajuan dikembalikan ke pemohon untuk revisi parsial.'
                : 'Seluruh berkas disetujui. Pengajuan diteruskan ke tahap Cek Fisik Bantuan.'
        );
    }

    public function submitPhysicalCheck(CheckPhysicalRequest $request, string $code): RedirectResponse
    {
        $mutationRequest = MutationRequest::query()
            ->with('vehicle')
            ->where('tracking_code', $code)
            ->firstOrFail();

        $this->authorize('submitPhysicalCheck', $mutationRequest);

        $normalize = static fn (string $value): string => strtoupper(preg_replace('/\s+/', '', $value) ?? '');

        $inputChassis = $normalize($request->string('chassis_no')->toString());
        $inputEngine = $normalize($request->string('engine_no')->toString());
        $storedChassis = $normalize($mutationRequest->vehicle->chassis_no);
        $storedEngine = $normalize($mutationRequest->vehicle->engine_no);

        if ($inputChassis !== $storedChassis || $inputEngine !== $storedEngine) {
            return back()
                ->withInput()
                ->withErrors(['chassis_no' => 'Nomor rangka atau nomor mesin tidak cocok dengan data BPKB.']);
        }

        $storedPath = $request->file('foto_gesek')->store("documents/{$mutationRequest->tracking_code}", 'local');

        try {
            $checkedAt = now();
            $hash = hash('sha256', "{$mutationRequest->tracking_code}|{$storedChassis}|{$storedEngine}|{$checkedAt->toIso8601String()}");

            $this->workflowService->transition(
                $mutationRequest,
                MutationStatus::ORIGIN_CLEARANCE,
                $request->user(),
                'Cek Fisik Bantuan Terverifikasi',
                "Nomor rangka & mesin cocok 100%. Hash integritas: {$hash}",
                MutationStatus::AWAITING_HELPER_CHECK,
                [
                    'physical_check_hash' => $hash,
                    'physical_checked_at' => $checkedAt,
                ],
                function (MutationRequest $locked) use ($storedPath, $request): void {
                    MutationDocument::create([
                        'mutation_request_id' => $locked->id,
                        'doc_type' => 'cek_fisik',
                        'file_path' => $storedPath,
                        'status' => 'approved',
                        'verified_by' => $request->user()->id,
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

        return back()->with('success', 'Cek fisik bantuan berhasil diverifikasi dan diteruskan ke Samsat Asal.');
    }

    public function reject(RejectMutationRequest $request, string $code): RedirectResponse
    {
        $mutationRequest = MutationRequest::query()
            ->where('tracking_code', $code)
            ->firstOrFail();

        $this->authorize('reject', $mutationRequest);

        $reason = $request->string('rejection_reason')->toString();

        try {
            $this->workflowService->transition(
                $mutationRequest,
                MutationStatus::REJECTED,
                $request->user(),
                'Pengajuan Ditolak Permanen',
                "Alasan penolakan: {$reason}",
                MutationStatus::from($mutationRequest->status),
                [
                    'rejection_reason' => $reason,
                ],
            );
        } catch (WorkflowConflictException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pengajuan mutasi telah ditolak secara permanen.');
    }

    public function issueEfiskal(string $code): RedirectResponse
    {
        $mutationRequest = MutationRequest::query()
            ->with('originOffice')
            ->where('tracking_code', $code)
            ->firstOrFail();

        $this->authorize('issueEfiskal', $mutationRequest);

        if (empty($mutationRequest->physical_check_hash)) {
            return back()->with('error', 'Hash cek fisik bantuan belum tersedia.');
        }

        $officeCode = $mutationRequest->originOffice->office_code;
        $fiscalNumber = sprintf(
            'FISK/%s/%s/%s',
            $officeCode,
            now()->format('Y/m'),
            str_pad((string) $mutationRequest->id, 5, '0', STR_PAD_LEFT)
        );
        $expiresAt = today()->addDays(30);

        try {
            $this->workflowService->transition(
                $mutationRequest,
                MutationStatus::DEST_REGISTRATION,
                auth()->user(),
                'e-Fiskal & Surat Jalan Diterbitkan',
                "Nomor e-Fiskal {$fiscalNumber} disahkan. Surat Jalan Sementara berlaku hingga {$expiresAt->format('d/m/Y')}.",
                MutationStatus::ORIGIN_CLEARANCE,
                [
                    'fiscal_number' => $fiscalNumber,
                    'temp_permit_expires_at' => $expiresAt,
                ],
            );
        } catch (WorkflowConflictException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Cabut berkas disahkan. e-Fiskal {$fiscalNumber} telah diterbitkan.");
    }

    public function issueVa(string $code, PaymentGatewayInterface $paymentGateway): RedirectResponse
    {
        $mutationRequest = MutationRequest::query()
            ->where('tracking_code', $code)
            ->firstOrFail();

        $this->authorize('issueVa', $mutationRequest);

        $vaNumber = $paymentGateway->createVirtualAccount($mutationRequest);

        try {
            $this->workflowService->transition(
                $mutationRequest,
                MutationStatus::AWAITING_PAYMENT,
                auth()->user(),
                'Virtual Account Pembayaran Terpadu Diterbitkan',
                "Tagihan PNBP terpadu sebesar Rp{$mutationRequest->pnbp_total} diterbitkan dengan nomor VA {$vaNumber}.",
                MutationStatus::DEST_REGISTRATION,
                [
                    'virtual_account_no' => $vaNumber,
                ],
            );
        } catch (WorkflowConflictException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Nomor VA pembayaran terpadu {$vaNumber} berhasil diterbitkan.");
    }

    public function complete(CompleteMutationRequest $request, string $code): RedirectResponse
    {
        $mutationRequest = MutationRequest::query()
            ->with('vehicle')
            ->where('tracking_code', $code)
            ->firstOrFail();

        $this->authorize('complete', $mutationRequest);

        $newPlate = $request->string('new_plate_number')->toString();
        $pickupSchedule = $request->string('pickup_schedule')->toString();

        try {
            $this->workflowService->transition(
                $mutationRequest,
                MutationStatus::COMPLETED,
                $request->user(),
                'Mutasi Selesai & Pelat Baru Diterbitkan',
                "Pelat nomor baru {$newPlate} ditetapkan. Jadwal pengambilan: {$pickupSchedule}.",
                MutationStatus::PAYMENT_VERIFICATION,
                [
                    'pickup_schedule' => $pickupSchedule,
                ],
                function (MutationRequest $locked) use ($newPlate): void {
                    $locked->vehicle()->update([
                        'new_plate_number' => $newPlate,
                    ]);
                    $locked->documents()
                        ->where('doc_type', 'bukti_bayar')
                        ->update([
                            'status' => 'approved',
                            'verified_by' => auth()->id(),
                        ]);
                },
            );
        } catch (WorkflowConflictException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Mutasi selesai. Pelat baru {$newPlate} dan jadwal pengambilan telah ditetapkan.");
    }
}
