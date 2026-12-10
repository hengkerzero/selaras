@php
    use App\Enums\MutationStatus;
    use App\Support\SelarasFormatter;
@endphp

<x-selaras-layout title="Dashboard Pemohon">
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard Pemohon</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Pantau status mutasi kendaraan lintas Samsat, tenggat SLA, dan tindakan yang diperlukan.
                </p>
            </div>
            <a
                href="{{ route('pemohon.mutations.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-selaras-navy px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-selaras-navy-light focus:outline-none focus:ring-2 focus:ring-selaras-navy focus:ring-offset-2"
            >
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
                </svg>
                <span>Ajukan Mutasi Baru</span>
            </a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        {{-- Ringkasan Statistik Pengajuan --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-600">Total Pengajuan</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['total'] }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Dalam Proses</p>
                <p class="mt-1 text-2xl font-bold text-blue-700">{{ $stats['active'] }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-amber-800">Perlu Tindakan</p>
                <p class="mt-1 text-2xl font-bold text-amber-800">{{ $stats['urgent'] }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Selesai</p>
                <p class="mt-1 text-2xl font-bold text-emerald-700">{{ $stats['completed'] }}</p>
            </div>
        </div>

        {{-- Banner Aksi Mendesak --}}
        @if ($stats['urgent'] > 0)
            <div role="status" class="flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-800" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                </svg>
                <div class="text-sm">
                    <p class="font-semibold text-amber-900">
                        Terdapat {{ $stats['urgent'] }} pengajuan yang memerlukan tindakan Anda.
                    </p>
                    <p class="mt-0.5 text-amber-800">
                        Segera lakukan unggah ulang dokumen yang ditolak atau selesaikan pembayaran PNBP melalui Virtual Account agar proses mutasi tidak tertunda.
                    </p>
                </div>
            </div>
        @endif

        @if ($mutations->isEmpty())
            <x-empty-state
                title="Belum ada pengajuan mutasi"
                description="Mulai pengajuan mutasi antar Samsat secara digital tanpa perlu bolak-balik ke kantor asal."
                action-label="Ajukan Mutasi Baru"
                :action-href="route('pemohon.mutations.create')"
                icon="document"
            />
        @else
            {{-- Daftar Kartu Mobile (< md) --}}
            <div class="space-y-4 md:hidden">
                @foreach ($mutations as $mutation)
                    @php
                        $detailUrl = \Illuminate\Support\Facades\Route::has('pemohon.mutations.show')
                            ? route('pemohon.mutations.show', $mutation->tracking_code)
                            : route('public.verify', $mutation->tracking_code);
                        $isRevisionNeeded = $mutation->status === MutationStatus::REVISION_NEEDED->value;
                        $isAwaitingPayment = $mutation->status === MutationStatus::AWAITING_PAYMENT->value;
                        $typeLabel = $mutation->mutation_type === 'balik_nama' ? 'Mutasi + Balik Nama' : 'Pindah Domisili';
                    @endphp
                    <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex flex-wrap items-start justify-between gap-2 border-b border-slate-100 pb-3">
                            <div>
                                <p class="font-mono text-sm font-bold text-slate-900">{{ $mutation->tracking_code }}</p>
                                <p class="text-xs font-medium text-slate-600">{{ $typeLabel }}</p>
                            </div>
                            <x-status-badge
                                :status="$mutation->status"
                                :sla-deadline="$mutation->sla_deadline"
                                :show-sla="$mutation->sla_deadline !== null"
                            />
                        </div>

                        @if ($isRevisionNeeded || $isAwaitingPayment)
                            <div class="mt-3">
                                <span class="inline-flex items-center gap-1.5 rounded-md border border-amber-300 bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-600" aria-hidden="true"></span>
                                    {{ $isRevisionNeeded ? 'Perlu Revisi Berkas' : 'Perlu Pembayaran VA' }}
                                </span>
                            </div>
                        @endif

                        <dl class="mt-3 space-y-2 text-xs text-slate-700">
                            <div class="flex justify-between gap-3">
                                <dt class="text-slate-600">Kendaraan</dt>
                                <dd class="text-right font-medium text-slate-900">
                                    <span class="font-mono font-semibold">{{ $mutation->vehicle?->plate_number ?? '-' }}</span>
                                    @if ($mutation->vehicle?->new_plate_number)
                                        <span class="text-emerald-700">→ {{ $mutation->vehicle->new_plate_number }}</span>
                                    @endif
                                    <span class="block font-normal text-slate-600">
                                        {{ $mutation->vehicle?->brand_model }} ({{ $mutation->vehicle?->manufacture_year }})
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-slate-600">Rute Samsat</dt>
                                <dd class="mt-0.5 font-medium text-slate-800">
                                    {{ $mutation->originOffice?->office_code ?? '-' }}
                                    → {{ $mutation->helperOffice?->office_code ?? '-' }}
                                    → {{ $mutation->destOffice?->office_code ?? '-' }}
                                </dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-slate-600">Total PNBP</dt>
                                <dd class="font-semibold text-slate-900">{{ SelarasFormatter::rupiah($mutation->pnbp_total) }}</dd>
                            </div>
                        </dl>

                        <div class="mt-4 border-t border-slate-100 pt-3">
                            <a
                                href="{{ $detailUrl }}"
                                class="inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-800 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                            >
                                Lihat Detail &amp; Progres
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Tabel Desktop (>= md) --}}
            <div class="hidden overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm md:block">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-700">
                        <tr>
                            <th scope="col" class="px-4 py-3.5">Kode &amp; Layanan</th>
                            <th scope="col" class="px-4 py-3.5">Kendaraan</th>
                            <th scope="col" class="px-4 py-3.5">Rute Samsat</th>
                            <th scope="col" class="px-4 py-3.5">Status &amp; SLA</th>
                            <th scope="col" class="px-4 py-3.5 text-right">PNBP Tetap</th>
                            <th scope="col" class="px-4 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-slate-700">
                        @foreach ($mutations as $mutation)
                            @php
                                $detailUrl = \Illuminate\Support\Facades\Route::has('pemohon.mutations.show')
                                    ? route('pemohon.mutations.show', $mutation->tracking_code)
                                    : route('public.verify', $mutation->tracking_code);
                                $isRevisionNeeded = $mutation->status === MutationStatus::REVISION_NEEDED->value;
                                $isAwaitingPayment = $mutation->status === MutationStatus::AWAITING_PAYMENT->value;
                                $typeLabel = $mutation->mutation_type === 'balik_nama' ? 'Mutasi + Balik Nama' : 'Pindah Domisili';
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-4 py-3.5 align-top">
                                    <p class="font-mono text-sm font-bold text-slate-900">{{ $mutation->tracking_code }}</p>
                                    <p class="mt-0.5 text-xs text-slate-600">{{ $typeLabel }}</p>
                                    @if ($isRevisionNeeded || $isAwaitingPayment)
                                        <span class="mt-1.5 inline-flex items-center gap-1 rounded border border-amber-300 bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-800">
                                            {{ $isRevisionNeeded ? 'Perlu Revisi Berkas' : 'Perlu Pembayaran VA' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 align-top">
                                    <p class="font-mono text-sm font-semibold text-slate-900">
                                        {{ $mutation->vehicle?->plate_number ?? '-' }}
                                        @if ($mutation->vehicle?->new_plate_number)
                                            <span class="text-emerald-700">→ {{ $mutation->vehicle->new_plate_number }}</span>
                                        @endif
                                    </p>
                                    <p class="mt-0.5 text-xs text-slate-600">
                                        {{ $mutation->vehicle?->brand_model ?? '-' }} ({{ $mutation->vehicle?->manufacture_year ?? '-' }})
                                    </p>
                                </td>
                                <td class="px-4 py-3.5 align-top text-xs">
                                    <p class="font-medium text-slate-900">
                                        {{ $mutation->originOffice?->name ?? '-' }}
                                    </p>
                                    <p class="mt-0.5 text-slate-600">
                                        Bantuan: {{ $mutation->helperOffice?->name ?? '-' }}
                                    </p>
                                    <p class="mt-0.5 text-slate-600">
                                        Tujuan: {{ $mutation->destOffice?->name ?? '-' }}
                                    </p>
                                </td>
                                <td class="px-4 py-3.5 align-top">
                                    <x-status-badge
                                        :status="$mutation->status"
                                        :sla-deadline="$mutation->sla_deadline"
                                        :show-sla="$mutation->sla_deadline !== null"
                                    />
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right align-top font-semibold text-slate-900">
                                    {{ SelarasFormatter::rupiah($mutation->pnbp_total) }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right align-top">
                                    <a
                                        href="{{ $detailUrl }}"
                                        class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-800 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                                    >
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-selaras-layout>
