<?php

namespace App\Http\Controllers;

use App\Contracts\PaymentGatewayInterface;
use App\Models\MutationRequest;
use App\Support\SelarasFormatter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Throwable;

class PdfDocumentController extends Controller
{
    use AuthorizesRequests;

    public function download(string $code, string $kind, PaymentGatewayInterface $paymentGateway): Response|RedirectResponse
    {
        if (! in_array($kind, ['surat_jalan', 'efiskal'], true)) {
            abort(404, 'Jenis dokumen PDF tidak ditemukan.');
        }

        $mutationRequest = MutationRequest::query()
            ->with(['user', 'vehicle', 'originOffice', 'helperOffice', 'destOffice'])
            ->where('tracking_code', $code)
            ->firstOrFail();

        $this->authorize('downloadPdf', $mutationRequest);

        $verifyUrl = route('public.verify', $mutationRequest->tracking_code);
        $pnbpBreakdown = $paymentGateway->calculatePnbp($mutationRequest->vehicle->vehicle_category);
        $maskedNik = SelarasFormatter::maskNik($mutationRequest->user?->nik);
        $printedAt = now();

        $view = $kind === 'surat_jalan' ? 'pdf.surat-jalan' : 'pdf.efiskal';
        $filename = $kind === 'surat_jalan'
            ? "Surat-Jalan-SELARAS-{$mutationRequest->tracking_code}.pdf"
            : "e-Fiskal-SELARAS-{$mutationRequest->tracking_code}.pdf";

        try {
            $qrSvg = QrCode::format('svg')->size(130)->margin(1)->generate($verifyUrl);
            $qrDataUri = 'data:image/svg+xml;base64,'.base64_encode((string) $qrSvg);

            return Pdf::loadView($view, [
                'mutationRequest' => $mutationRequest,
                'verifyUrl' => $verifyUrl,
                'qrDataUri' => $qrDataUri,
                'pnbpBreakdown' => $pnbpBreakdown,
                'maskedNik' => $maskedNik,
                'printedAt' => $printedAt,
            ])->setPaper('a4', 'portrait')->download($filename);
        } catch (Throwable $e) {
            Log::error('Gagal merender dokumen PDF SELARAS.', [
                'tracking_code' => $code,
                'kind' => $kind,
                'message' => $e->getMessage(),
            ]);

            return back()->with('error', 'Dokumen PDF gagal dibuat. Silakan coba beberapa saat lagi.');
        }
    }
}
