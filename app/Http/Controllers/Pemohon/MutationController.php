<?php

namespace App\Http\Controllers\Pemohon;

use App\Enums\MutationStatus;
use App\Exceptions\WorkflowConflictException;
use App\Http\Controllers\Controller;
use App\Models\MutationDocument;
use App\Models\MutationRequest;
use App\Services\MutationWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MutationController extends Controller
{
    public function __construct(
        private readonly MutationWorkflowService $workflowService,
    ) {}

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
                'Pemohon mengunggah bukti pembayaran Single-Billing VA dan menunggu verifikasi Samsat Tujuan.',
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
