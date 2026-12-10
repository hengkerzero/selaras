<?php

namespace App\Http\Controllers\Petugas;

use App\Enums\MutationStatus;
use App\Http\Controllers\Controller;
use App\Models\MutationRequest;
use App\Support\SelarasFormatter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('samsatOffice');
        $office = $user->samsatOffice;
        $officeId = $user->samsat_office_id;

        $requestedTab = (string) $request->query('tab', 'keluar');
        $activeTab = in_array($requestedTab, ['keluar', 'bantuan', 'masuk'], true) ? $requestedTab : 'keluar';
        $search = trim((string) $request->query('q', ''));

        if ($officeId === null) {
            $queues = [
                'keluar' => collect(),
                'bantuan' => collect(),
                'masuk' => collect(),
            ];
        } else {
            $all = MutationRequest::query()
                ->with(['user', 'vehicle', 'originOffice', 'helperOffice', 'destOffice'])
                ->where(function ($query) use ($officeId): void {
                    $query->where(function ($q) use ($officeId): void {
                        $q->where('origin_office_id', $officeId)
                            ->whereIn('status', [
                                MutationStatus::PENDING_DOC_CHECK->value,
                                MutationStatus::ORIGIN_CLEARANCE->value,
                            ]);
                    })->orWhere(function ($q) use ($officeId): void {
                        $q->where('helper_office_id', $officeId)
                            ->where('status', MutationStatus::AWAITING_HELPER_CHECK->value);
                    })->orWhere(function ($q) use ($officeId): void {
                        $q->where('dest_office_id', $officeId)
                            ->whereIn('status', [
                                MutationStatus::DEST_REGISTRATION->value,
                                MutationStatus::PAYMENT_VERIFICATION->value,
                            ]);
                    });
                })
                ->when($search !== '', function ($query) use ($search): void {
                    $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
                    $like = "%{$escaped}%";

                    $query->where(function ($sub) use ($like): void {
                        $sub->where('tracking_code', 'like', $like)
                            ->orWhereHas('vehicle', function ($vehicleQuery) use ($like): void {
                                $vehicleQuery->where('plate_number', 'like', $like)
                                    ->orWhere('new_plate_number', 'like', $like);
                            })
                            ->orWhereHas('user', function ($userQuery) use ($like): void {
                                $userQuery->where('name', 'like', $like);
                            });
                    });
                })
                ->orderByRaw('CASE WHEN sla_deadline IS NULL THEN 1 ELSE 0 END')
                ->orderBy('sla_deadline')
                ->latest()
                ->get();

            $queues = [
                'keluar' => $all->filter(fn (MutationRequest $item): bool => (int) $item->origin_office_id === (int) $officeId
                    && in_array($item->status, [
                        MutationStatus::PENDING_DOC_CHECK->value,
                        MutationStatus::ORIGIN_CLEARANCE->value,
                    ], true))->values(),
                'bantuan' => $all->filter(fn (MutationRequest $item): bool => (int) $item->helper_office_id === (int) $officeId
                    && $item->status === MutationStatus::AWAITING_HELPER_CHECK->value)->values(),
                'masuk' => $all->filter(fn (MutationRequest $item): bool => (int) $item->dest_office_id === (int) $officeId
                    && in_array($item->status, [
                        MutationStatus::DEST_REGISTRATION->value,
                        MutationStatus::PAYMENT_VERIFICATION->value,
                    ], true))->values(),
            ];
        }

        $counts = [
            'keluar' => $queues['keluar']->count(),
            'bantuan' => $queues['bantuan']->count(),
            'masuk' => $queues['masuk']->count(),
        ];
        $counts['total'] = $counts['keluar'] + $counts['bantuan'] + $counts['masuk'];

        $overdueCount = collect($queues)
            ->flatten(1)
            ->filter(fn (MutationRequest $item): bool => SelarasFormatter::isSlaOverdue($item->sla_deadline))
            ->count();

        return view('petugas.dashboard', compact('office', 'activeTab', 'search', 'queues', 'counts', 'overdueCount'));
    }
}
