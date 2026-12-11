<?php

namespace App\Http\Controllers;

use App\Enums\MutationStatus;
use App\Models\MutationLog;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Support\SelarasFormatter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class WelcomeController extends Controller
{
    /**
     * Tampilkan halaman beranda pasca-login untuk seluruh peran (pemohon dan petugas_samsat).
     */
    public function __invoke(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $isPetugas = $user->role === 'petugas_samsat';

        $summary = $isPetugas
            ? $this->buildPetugasSummary($user)
            : $this->buildPemohonSummary($user);

        return view('welcome', [
            'user' => $user,
            'isPetugas' => $isPetugas,
            'office' => $summary['office'],
            'stats' => $summary['stats'],
            'featuredMutation' => $summary['featuredMutation'],
            'recentMutations' => $summary['recentMutations'],
            'recentLogs' => $summary['recentLogs'],
            'slaTargets' => [
                'verifikasi' => '24 Jam',
                'bayar' => '12 Jam',
                'jeda' => 'Dijeda saat menunggu Pemohon / Cek Fisik Bantuan',
            ],
            'referenceTariffs' => [
                [
                    'label' => 'Roda 2 / Roda 3',
                    'asal' => 150000,
                    'tujuan' => 385000,
                    'total' => 535000,
                ],
                [
                    'label' => 'Roda 4 atau Lebih',
                    'asal' => 250000,
                    'tujuan' => 675000,
                    'total' => 925000,
                ],
            ],
            'primaryRoute' => $isPetugas ? route('petugas.dashboard') : route('pemohon.dashboard'),
            'primaryLabel' => $isPetugas ? 'Buka Antrean Petugas' : 'Buka Dashboard Pemohon',
        ]);
    }

    /**
     * Susun ringkasan antrean kantor, 4 berkas teratas, dan log audit terbaru untuk petugas Samsat.
     *
     * @return array{
     *     office: SamsatOffice|null,
     *     stats: array{total: int, keluar: int, bantuan: int, masuk: int, overdue: int},
     *     featuredMutation: MutationRequest|null,
     *     recentMutations: Collection<int, MutationRequest>,
     *     recentLogs: Collection<int, MutationLog>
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
                'recentMutations' => new Collection,
                'recentLogs' => new Collection,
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
            'recentMutations' => $officeQueue->take(4)->values(),
            'recentLogs' => $this->fetchRecentLogs(officeId: $officeId),
        ];
    }

    /**
     * Susun ringkasan pengajuan pribadi, 4 pengajuan terbaru, dan riwayat log progres pemohon.
     *
     * @return array{
     *     office: null,
     *     stats: array{total: int, active: int, urgent: int, completed: int},
     *     featuredMutation: MutationRequest|null,
     *     recentMutations: Collection<int, MutationRequest>,
     *     recentLogs: Collection<int, MutationLog>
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

        $recentLogs = $mutations->isEmpty()
            ? new Collection
            : $this->fetchRecentLogs(userId: (int) $user->id);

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
            'recentMutations' => $mutations->take(4)->values(),
            'recentLogs' => $recentLogs,
        ];
    }

    /**
     * Ambil maksimal 4 log transisi terbaru secara terisolasi berdasarkan pemilik atau kantor Samsat.
     *
     * @return Collection<int, MutationLog>
     */
    private function fetchRecentLogs(?int $userId = null, ?int $officeId = null): Collection
    {
        return MutationLog::query()
            ->join('mutation_requests', 'mutation_requests.id', '=', 'mutation_logs.mutation_request_id')
            ->when($userId !== null, function ($query) use ($userId): void {
                $query->where('mutation_requests.user_id', $userId);
            })
            ->when($officeId !== null, function ($query) use ($officeId): void {
                $query->where(function ($q) use ($officeId): void {
                    $q->where('mutation_requests.origin_office_id', $officeId)
                        ->orWhere('mutation_requests.helper_office_id', $officeId)
                        ->orWhere('mutation_requests.dest_office_id', $officeId);
                });
            })
            ->latest('mutation_logs.created_at')
            ->limit(4)
            ->get([
                'mutation_logs.id',
                'mutation_logs.mutation_request_id',
                'mutation_logs.status_from',
                'mutation_logs.status_to',
                'mutation_logs.title',
                'mutation_logs.description',
                'mutation_logs.is_sla_overdue',
                'mutation_logs.created_at',
                'mutation_requests.tracking_code as tracking_code',
            ]);
    }
}
