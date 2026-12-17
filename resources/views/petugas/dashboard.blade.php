@php
    use App\Support\SelarasFormatter;

    $activeQueue = $queues[$activeTab] ?? collect();
    $tabs = [
        'keluar' => [
            'label' => 'Mutasi Keluar',
            'count' => $counts['keluar'],
            'emptyTitle' => 'Tidak ada antrean Mutasi Keluar',
            'emptyDesc' => 'Belum ada pengajuan masuk pada tahap verifikasi berkas atau cabut berkas untuk kantor Anda.',
        ],
        'bantuan' => [
            'label' => 'Cek Fisik Bantuan',
            'count' => $counts['bantuan'],
            'emptyTitle' => 'Tidak ada antrean Cek Fisik Bantuan',
            'emptyDesc' => 'Belum ada kendaraan yang dijadwalkan untuk pemeriksaan fisik bantuan di kantor Anda.',
        ],
        'masuk' => [
            'label' => 'Mutasi Masuk',
            'count' => $counts['masuk'],
            'emptyTitle' => 'Tidak ada antrean Mutasi Masuk',
            'emptyDesc' => 'Belum ada pengajuan tahap registrasi tujuan atau verifikasi pembayaran PNBP di kantor Anda.',
        ],
    ];
    $currentTabMeta = $tabs[$activeTab];
@endphp

<x-selaras-layout title="Antrean Kerja Petugas">
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-[#142B4F] sm:text-3xl">
                    Antrean Kerja Petugas
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    @if ($office)
                        Kantor Aktif: <strong class="text-[#142B4F]">[{{ $office->office_code }}] {{ $office->name }}</strong> — {{ $office->city }}, {{ $office->province }}
                    @else
                        Akun petugas belum ditugaskan ke kantor Samsat.
                    @endif
                </p>
            </div>

            <a
                href="{{ route('petugas.sla-log') }}"
                class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-[#142B4F] shadow-xs transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
            >
                Catatan Ketepatan Waktu
            </a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
        {{-- KPI Ringkasan Antrean --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Mutasi Keluar</p>
                <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#142B4F]">{{ $counts['keluar'] }}</p>
            </div>
            <div class="rounded-xl border border-[#CBD5E1] bg-white p-5 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-[#1E3A5F]">Cek Fisik Bantuan</p>
                <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#1E3A5F]">{{ $counts['bantuan'] }}</p>
            </div>
            <div class="rounded-xl border border-[#B8DDD0] bg-white p-5 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-[#0F766E]">Mutasi Masuk</p>
                <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#0F766E]">{{ $counts['masuk'] }}</p>
            </div>
            <div class="rounded-xl border p-5 shadow-xs {{ $overdueCount > 0 ? 'border-[#F3C6C6] border-l-4 border-l-[#991B1B] bg-[#FDF2F2]' : 'border-slate-200 bg-white' }}">
                <p class="text-xs font-bold uppercase tracking-wider {{ $overdueCount > 0 ? 'text-[#991B1B]' : 'text-slate-600' }}">Melewati Batas Waktu</p>
                <p class="mt-1.5 font-mono text-3xl font-extrabold {{ $overdueCount > 0 ? 'text-[#991B1B]' : 'text-[#142B4F]' }}">{{ $overdueCount }}</p>
            </div>
        </div>

        {{-- Bar Pencarian Cepat (FR-07.6) --}}
        <form
            method="GET"
            action="{{ route('petugas.dashboard') }}"
            class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-xs sm:flex-row sm:items-center"
        >
            <input type="hidden" name="tab" value="{{ $activeTab }}" />
            <div class="relative flex-1">
                <label for="petugas-queue-search" class="sr-only">
                    Cari kode tracking, nomor polisi, atau nama pemohon
                </label>
                <input
                    id="petugas-queue-search"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari kode tracking, nomor polisi (lama/baru), atau nama pemohon..."
                    class="block w-full rounded-lg border-slate-200 bg-white text-sm text-[#142B4F] shadow-xs focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                />
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-[#0F766E] px-5 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                >
                    Cari
                </button>
                @if ($search !== '')
                    <a
                        href="{{ route('petugas.dashboard', ['tab' => $activeTab]) }}"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-[#142B4F] transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        Reset Filter
                    </a>
                @endif
            </div>
        </form>

        {{-- Navigasi 3 Tab Antrean --}}
        <div class="border-b border-slate-200">
            <nav aria-label="Kategori antrean petugas" class="-mb-px flex flex-wrap gap-2 sm:gap-4">
                @foreach ($tabs as $tabKey => $tabMeta)
                    @php $isActive = $activeTab === $tabKey; @endphp
                    <a
                        href="{{ route('petugas.dashboard', array_filter(['tab' => $tabKey, 'q' => $search !== '' ? $search : null])) }}"
                        @if ($isActive) aria-current="page" @endif
                        class="inline-flex items-center gap-2 border-b-2 px-3 py-3 text-sm font-bold transition focus:outline-none focus:ring-2 focus:ring-[#0F766E] {{ $isActive ? 'border-[#0F766E] text-[#142B4F]' : 'border-transparent text-slate-600 hover:border-slate-300 hover:text-[#142B4F]' }}"
                    >
                        <span>{{ $tabMeta['label'] }}</span>
                        <span class="inline-flex min-w-[1.5rem] items-center justify-center rounded-full px-2 py-0.5 text-xs font-bold {{ $isActive ? 'bg-[#142B4F] text-white' : 'bg-[#EEF3F8] text-[#1E3A5F]' }}">
                            {{ $tabMeta['count'] }}
                        </span>
                    </a>
                @endforeach
            </nav>
        </div>

        @if ($activeQueue->isEmpty())
            @if ($search !== '')
                <x-empty-state
                    :title="'Tidak ada hasil untuk: ' . $search"
                    :description="'Tidak ditemukan pengajuan yang cocok di tab ' . $currentTabMeta['label'] . '. Coba kata kunci lain atau reset filter pencarian.'"
                    action-label="Reset Pencarian"
                    :action-href="route('petugas.dashboard', ['tab' => $activeTab])"
                    icon="inbox"
                />
            @else
                <x-empty-state
                    :title="$currentTabMeta['emptyTitle']"
                    :description="$currentTabMeta['emptyDesc']"
                    icon="inbox"
                />
            @endif
        @else
            {{-- Daftar Kartu Mobile (< md) --}}
            <div class="space-y-4 md:hidden">
                @foreach ($activeQueue as $item)
                    @php
                        $typeLabel = $item->mutation_type === 'balik_nama' ? 'Mutasi + Balik Nama' : 'Pindah Domisili';
                    @endphp
                    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                        <div class="flex flex-wrap items-start justify-between gap-2 border-b border-slate-200 pb-3">
                            <div>
                                <p class="font-mono text-sm font-bold text-[#142B4F]">{{ $item->tracking_code }}</p>
                                <p class="text-xs font-medium text-slate-600">{{ $typeLabel }}</p>
                            </div>
                            <x-status-badge
                                :status="$item->status"
                                :sla-deadline="$item->sla_deadline"
                                :show-sla="$item->sla_deadline !== null"
                            />
                        </div>

                        <dl class="mt-3.5 space-y-2 text-xs text-slate-700">
                            <div class="flex justify-between gap-2">
                                <dt class="font-medium text-slate-600">Kendaraan</dt>
                                <dd class="text-right font-bold text-[#142B4F]">
                                    <span class="font-mono">{{ $item->vehicle?->plate_number ?? '-' }}</span> — {{ $item->vehicle?->brand_model ?? '-' }}
                                </dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="font-medium text-slate-600">Pemohon</dt>
                                <dd class="font-semibold text-[#142B4F]">{{ $item->user?->name ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="font-medium text-slate-600">Rute</dt>
                                <dd class="font-semibold text-[#142B4F]">
                                    {{ $item->originOffice?->office_code ?? '-' }}
                                    <span class="text-[#0F766E]">&rarr;</span> {{ $item->helperOffice?->office_code ?? '-' }}
                                    <span class="text-[#0F766E]">&rarr;</span> {{ $item->destOffice?->office_code ?? '-' }}
                                </dd>
                            </div>
                        </dl>

                        <div class="mt-4 border-t border-slate-200 pt-3.5">
                            <a
                                href="{{ route('petugas.mutations.show', $item->tracking_code) }}"
                                class="inline-flex w-full items-center justify-center rounded-lg bg-[#0F766E] px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                            >
                                Buka Workspace
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Tabel Antrean Desktop (>= md) --}}
            <div class="hidden overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs md:block">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-[#F7F9FB] text-xs font-bold uppercase tracking-wider text-[#142B4F]">
                            <tr>
                                <th scope="col" class="px-5 py-3.5">Kode &amp; Layanan</th>
                                <th scope="col" class="px-5 py-3.5">Kendaraan &amp; Pemohon</th>
                                <th scope="col" class="px-5 py-3.5">Rute Samsat</th>
                                <th scope="col" class="px-5 py-3.5">Status &amp; Batas Waktu</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-slate-700">
                            @foreach ($activeQueue as $item)
                                @php
                                    $typeLabel = $item->mutation_type === 'balik_nama' ? 'Mutasi + Balik Nama' : 'Pindah Domisili';
                                @endphp
                                <tr class="transition-colors hover:bg-[#F7F9FB]">
                                    <td class="whitespace-nowrap px-5 py-4 align-top">
                                        <p class="font-mono text-sm font-bold text-[#142B4F]">{{ $item->tracking_code }}</p>
                                        <p class="mt-0.5 text-xs text-slate-600">{{ $typeLabel }}</p>
                                    </td>
                                    <td class="px-5 py-4 align-top">
                                        <p class="font-mono text-sm font-bold text-[#142B4F]">
                                            {{ $item->vehicle?->plate_number ?? '-' }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-slate-600">
                                            {{ $item->vehicle?->brand_model ?? '-' }} • {{ $item->user?->name ?? '-' }}
                                        </p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 align-top text-xs font-bold text-[#142B4F]">
                                        {{ $item->originOffice?->office_code ?? '-' }}
                                        <span class="text-[#0F766E]">&rarr;</span> {{ $item->helperOffice?->office_code ?? '-' }}
                                        <span class="text-[#0F766E]">&rarr;</span> {{ $item->destOffice?->office_code ?? '-' }}
                                    </td>
                                    <td class="px-5 py-4 align-top">
                                        <x-status-badge
                                            :status="$item->status"
                                            :sla-deadline="$item->sla_deadline"
                                            :show-sla="$item->sla_deadline !== null"
                                        />
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right align-top">
                                        <a
                                            href="{{ route('petugas.mutations.show', $item->tracking_code) }}"
                                            class="inline-flex items-center rounded-lg bg-[#0F766E] px-4 py-1.5 text-xs font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                                        >
                                            Buka Workspace
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-selaras-layout>
