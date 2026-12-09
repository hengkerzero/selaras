<?php

namespace App\Http\Controllers\Petugas;

use App\Enums\MutationStatus;
use App\Exceptions\WorkflowConflictException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Petugas\CheckPhysicalRequest;
use App\Http\Requests\Petugas\RejectMutationRequest;
use App\Models\MutationDocument;
use App\Models\MutationRequest;
use App\Services\MutationWorkflowService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MutationController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        private readonly MutationWorkflowService $workflowService,
    ) {}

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
}
