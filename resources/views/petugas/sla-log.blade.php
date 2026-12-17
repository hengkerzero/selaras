<x-selaras-layout title="Catatan Ketepatan Waktu Kantor — SELARAS">
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-[#142B4F] sm:text-3xl">
                    Catatan Ketepatan Waktu Layanan
                </h1>
                <p class="mt-1 text-sm text-slate-600">Rekap kepatuhan batas waktu layanan pada kantor Samsat Anda.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('petugas.dashboard') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-[#142B4F] shadow-xs transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                >
                    &larr; Antrean Kerja
                </a>
                <a
                    href="{{ route('petugas.sla-log.export') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-[#0F766E] px-5 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                >
                    Ekspor CSV
                </a>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-6xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Tahap Terpantau</p>
                <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#142B4F]">{{ $total }}</p>
            </div>
            <div class="rounded-xl border border-[#B8DDD0] bg-white p-5 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-[#0F5132]">Tepat Waktu</p>
                <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#0F5132]">{{ $onTime }}</p>
            </div>
            <div class="rounded-xl border border-[#F3C6C6] bg-white p-5 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-[#991B1B]">Terlambat</p>
                <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#991B1B]">{{ $overdue }}</p>
            </div>
            <div class="rounded-xl border border-[#CBD5E1] bg-[#EEF3F8] p-5 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-[#1E3A5F]">Kepatuhan</p>
                <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#142B4F]">{{ $complianceRate }}%</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-[#F7F9FB] text-left text-xs font-bold uppercase tracking-wider text-[#142B4F]">
                        <tr>
                            <th scope="col" class="px-5 py-3.5">Kode Lacak</th>
                            <th scope="col" class="px-5 py-3.5">Aktivitas</th>
                            <th scope="col" class="px-5 py-3.5">Aktor</th>
                            <th scope="col" class="px-5 py-3.5">Waktu</th>
                            <th scope="col" class="px-5 py-3.5">Ketepatan Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-slate-700">
                        @forelse ($logs as $log)
                            <tr class="transition-colors hover:bg-[#F7F9FB]">
                                <td class="px-5 py-4 font-mono font-bold text-[#142B4F]">{{ $log->mutationRequest?->tracking_code ?? '-' }}</td>
                                <td class="px-5 py-4 font-medium text-slate-800">{{ $log->title }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $log->actor?->name ?? 'Sistem' }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $log->created_at?->format('d M Y H:i') }}</td>
                                <td class="px-5 py-4">
                                    @if (! in_array($log->status_from, $auditedStages, true))
                                        <span class="inline-flex rounded-full border border-slate-200 bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-700">Tanpa Tenggat</span>
                                    @elseif ($log->is_sla_overdue)
                                        <span class="inline-flex rounded-full border border-[#F3C6C6] bg-[#FDF2F2] px-2.5 py-0.5 text-xs font-bold text-[#991B1B]">Terlambat</span>
                                    @else
                                        <span class="inline-flex rounded-full border border-[#B8DDD0] bg-[#ECF6F2] px-2.5 py-0.5 text-xs font-bold text-[#0F5132]">Tepat Waktu</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-slate-600">Belum ada catatan aktivitas ketepatan waktu untuk kantor ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $logs->links() }}
        </div>
    </div>
</x-selaras-layout>
