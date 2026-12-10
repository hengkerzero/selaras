<x-selaras-layout title="Log Kinerja SLA Kantor — SELARAS">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Log Transparansi & Kinerja SLA</h1>
                <p class="text-sm text-slate-600 mt-1">Rekapitulasi kepatuhan SLA transisi berkas pada kantor Samsat Anda.</p>
            </div>
            <a href="{{ route('petugas.sla-log.export') }}" class="inline-flex items-center px-4 py-2 bg-slate-900 text-white text-sm font-medium rounded-lg hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500">
                Ekspor CSV
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div class="bg-white border border-slate-200 rounded-xl p-4">
                <p class="text-xs font-medium text-slate-600 uppercase">Total Log</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $total }}</p>
            </div>
            <div class="bg-white border border-slate-200 rounded-xl p-4">
                <p class="text-xs font-medium text-emerald-700 uppercase">On-Time</p>
                <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $onTime }}</p>
            </div>
            <div class="bg-white border border-slate-200 rounded-xl p-4">
                <p class="text-xs font-medium text-red-700 uppercase">Overdue</p>
                <p class="text-2xl font-bold text-red-700 mt-1">{{ $overdue }}</p>
            </div>
            <div class="bg-white border border-slate-200 rounded-xl p-4">
                <p class="text-xs font-medium text-blue-700 uppercase">Kepatuhan</p>
                <p class="text-2xl font-bold text-blue-700 mt-1">{{ $complianceRate }}%</p>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-600">
                    <tr>
                        <th scope="col" class="px-4 py-3">Kode Tracking</th>
                        <th scope="col" class="px-4 py-3">Aktivitas</th>
                        <th scope="col" class="px-4 py-3">Aktor</th>
                        <th scope="col" class="px-4 py-3">Waktu</th>
                        <th scope="col" class="px-4 py-3">SLA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($logs as $log)
                        <tr>
                            <td class="px-4 py-3 font-mono font-medium text-slate-900">{{ $log->mutationRequest?->tracking_code ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $log->title }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $log->actor?->name ?? 'Sistem' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $log->created_at?->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3">
                                @if ($log->is_sla_overdue)
                                    <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-red-50 text-red-700 border border-red-200">Overdue</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">On-Time</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-600">Belum ada log aktivitas SLA untuk kantor ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $logs->links() }}
        </div>
    </div>
</x-selaras-layout>
