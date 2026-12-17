<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\MutationLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SlaLogController extends Controller
{
    private const AUDITED_STAGES = [
        'pending_doc_check',
        'origin_clearance',
        'dest_registration',
        'payment_verification',
    ];

    public function index(Request $request): View
    {
        $officeId = (int) $request->user()->samsat_office_id;

        $baseQuery = $this->officeLogsQuery($officeId);
        $auditedQuery = (clone $baseQuery)->whereIn('status_from', self::AUDITED_STAGES);

        $total = (clone $auditedQuery)->count();
        $overdue = (clone $auditedQuery)->where('is_sla_overdue', true)->count();
        $onTime = $total - $overdue;
        $complianceRate = $total > 0 ? (int) round(($onTime / $total) * 100) : 100;

        $logs = $baseQuery
            ->with(['mutationRequest.vehicle', 'actor'])
            ->latest('created_at')
            ->paginate(15);

        $auditedStages = self::AUDITED_STAGES;

        return view('petugas.sla-log', compact('total', 'onTime', 'overdue', 'complianceRate', 'logs', 'auditedStages'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $officeId = (int) $request->user()->samsat_office_id;
        $logs = $this->officeLogsQuery($officeId)
            ->with(['mutationRequest.vehicle', 'actor'])
            ->latest('created_at')
            ->get();

        $filename = 'rekap-sla-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($logs): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Kode Lacak', 'Nopol', 'Status Dari', 'Status Ke', 'Petugas', 'Waktu', 'Ketepatan Waktu']);

            foreach ($logs as $log) {
                $isAudited = in_array($log->status_from, self::AUDITED_STAGES, true);
                $slaStatus = $isAudited ? ($log->is_sla_overdue ? 'Terlambat' : 'Tepat Waktu') : 'Tanpa Tenggat';

                fputcsv($handle, [
                    $log->mutationRequest?->tracking_code ?? '-',
                    $log->mutationRequest?->vehicle?->plate_number ?? '-',
                    $log->status_from ?? '-',
                    $log->status_to,
                    $log->actor?->name ?? 'Sistem',
                    $log->created_at?->format('Y-m-d H:i:s') ?? '-',
                    $slaStatus,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function officeLogsQuery(int $officeId): Builder
    {
        return MutationLog::query()->whereHas('mutationRequest', function (Builder $query) use ($officeId): void {
            $query->where('origin_office_id', $officeId)
                ->orWhere('helper_office_id', $officeId)
                ->orWhere('dest_office_id', $officeId);
        });
    }
}
