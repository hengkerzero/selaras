<?php

namespace App\Http\Controllers;

use App\Enums\MutationStatus;
use App\Models\MutationRequest;
use App\Models\User;
use App\Support\SelarasFormatter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    /**
     * Tampilkan halaman selamat datang pasca-login untuk seluruh peran (pemohon dan petugas_samsat).
     */
    public function __invoke(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $isPetugas = $user->role === 'petugas_samsat';

        if ($isPetugas) {
            $summary = $this->buildPetugasSummary($user);
        } else {
            $summary = $this->buildPemohonSummary($user);
        }

        return view('welcome', [
            'user' => $user,
            'isPetugas' => $isPetugas,
            'office' => $summary['office'],
            'stats' => $summary['stats'],
            'featuredMutation' => $summary['featuredMutation'],
            'primaryRoute' => $isPetugas ? route('petugas.dashboard') : route('pemohon.dashboard'),
            'primaryLabel' => $isPetugas ? 'Buka Antrean Petugas' : 'Buka Dashboard Pemohon',
        ]);
    }

    /**
     * Susun ringkasan antrean kantor untuk akun petugas Samsat tanpa N+1 query.
     *
     * @return array{
     *     office: \App\Models\SamsatOffice|null,
     *     stats: array{total: int, keluar: int, bantuan: int, masuk: int, overdue: int},
     *     featuredMutation: MutationRequest|null
     * }
     */
    private function buildPetugasSummary(User $user): array
    {
        if ($user->samsat_office_id !== null) {
            $user->load('samsatOffice');
        }

        $office = $user->samsatOffice;

        if ($office === null) {
            return [
                'office' => null,
                'stats' => [
                    'total' => 0,
                    'keluar' => 0,
                    'bantuan' => 0,
                    'masuk' => 0,
                    'overdue' => 0,
                ],
                'featuredMutation' => null,
            ];
        }

        $officeId = (int) $office->id;

        $officeQueue = MutationRequest::query()
            ->with(['vehicle', 'originOffice', 'helperOffice', 'destOffice'])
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
            ->orderByRaw('CASE WHEN sla_deadline IS NULL THEN 1 ELSE 0 END')
            ->orderBy('sla_deadline')
            ->latest('updated_at')
            ->get();

        $keluar = $officeQueue->filter(fn (MutationRequest $item): bool => (int) $item->origin_office_id === $officeId
            && in_array($item->status, [
                MutationStatus::PENDING_DOC_CHECK->value,
                MutationStatus::ORIGIN_CLEARANCE->value,
            ], true))->count();

        $bantuan = $officeQueue->filter(fn (MutationRequest $item): bool => (int) $item->helper_office_id === $officeId
            && $item->status === MutationStatus::AWAITING_HELPER_CHECK->value)->count();

        $masuk = $officeQueue->filter(fn (MutationRequest $item): bool => (int) $item->dest_office_id === $officeId
            && in_array($item->status, [
                MutationStatus::DEST_REGISTRATION->value,
                MutationStatus::PAYMENT_VERIFICATION->value,
            ], true))->count();

        $overdue = $officeQueue->filter(
            fn (MutationRequest $item): bool => SelarasFormatter::isSlaOverdue($item->sla_deadline)
        )->count();

        $featuredMutation = $officeQueue->first(
            fn (MutationRequest $item): bool => SelarasFormatter::isSlaOverdue($item->sla_deadline)
        ) ?? $officeQueue->first();

        return [
            'office' => $office,
            'stats' => [
                'total' => $officeQueue->count(),
                'keluar' => $keluar,
                'bantuan' => $bantuan,
                'masuk' => $masuk,
                'overdue' => $overdue,
            ],
            'featuredMutation' => $featuredMutation,
        ];
    }

    /**
     * Susun ringkasan pengajuan mutasi pribadi untuk pemohon tanpa N+1 query.
     *
     * @return array{
     *     office: null,
     *     stats: array{total: int, active: int, urgent: int, completed: int},
     *     featuredMutation: MutationRequest|null
     * }
     */
    private function buildPemohonSummary(User $user): array
    {
        $mutations = MutationRequest::query()
            ->with(['vehicle', 'originOffice', 'helperOffice', 'destOffice'])
            ->where('user_id', $user->id)
            ->latest('updated_at')
            ->get();

        $urgentStatuses = [
            MutationStatus::REVISION_NEEDED->value,
            MutationStatus::AWAITING_PAYMENT->value,
        ];

        $featuredMutation = $mutations->first(
            fn (MutationRequest $item): bool => in_array($item->status, $urgentStatuses, true)
        ) ?? $mutations->first(
            fn (MutationRequest $item): bool => MutationStatus::from($item->status)->isActive()
        ) ?? $mutations->first();

        return [
            'office' => null,
            'stats' => [
                'total' => $mutations->count(),
                'active' => $mutations->filter(
                    fn (MutationRequest $item): bool => MutationStatus::from($item->status)->isActive()
                )->count(),
                'urgent' => $mutations->filter(
                    fn (MutationRequest $item): bool => in_array($item->status, $urgentStatuses, true)
                )->count(),
                'completed' => $mutations->where('status', MutationStatus::COMPLETED->value)->count(),
            ],
            'featuredMutation' => $featuredMutation,
        ];
    }
}
