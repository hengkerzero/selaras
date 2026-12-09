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
    public function index(Request $request): View
    {
        $officeId = (int) $request->user()->samsat_office_id;

        $baseQuery = $this->officeLogsQuery($officeId);

        $total = (clone $baseQuery)->count();
        $overdue = (clone $baseQuery)->where('is_sla_overdue', true)->count();
        $onTime = $total - $overdue;
        $complianceRate = $total > 0 ? (int) round(($onTime / $total) * 100) : 100;

        $logs = $baseQuery
            ->with(['mutationRequest.vehicle', 'actor'])
            ->latest('created_at')
            ->paginate(15);

        return view('petugas.sla-log', compact('total', 'onTime', 'overdue', 'complianceRate', 'logs'));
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
            fputcsv($handle, ['Kode Tracking', 'Nopol', 'Status Dari', 'Status Ke', 'Petugas', 'Waktu', 'Status SLA']);

            foreach ($logs as $log) {
                fputcsv($handle, [
                    $log->mutationRequest?->tracking_code ?? '-',
                    $log->mutationRequest?->vehicle?->plate_number ?? '-',
                    $log->status_from ?? '-',
                    $log->status_to,
                    $log->actor?->name ?? 'Sistem',
                    $log->created_at?->format('Y-m-d H:i:s') ?? '-',
                    $log->is_sla_overdue ? 'Overdue' : 'On-Time',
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
