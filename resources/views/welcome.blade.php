@php
    use App\Support\SelarasFormatter;

    $spotlightRoute = $featuredMutation !== null
        ? route($isPetugas ? 'petugas.mutations.show' : 'pemohon.mutations.show', $featuredMutation->tracking_code)
        : $primaryRoute;
@endphp

<x-selaras-layout title="Selamat Datang">
    <x-slot name="header">
        <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
            <div class="space-y-5 lg:col-span-8">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#CBD5E1] bg-[#EEF3F8] px-3 py-1 text-xs font-bold text-[#1E3A5F]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#0F766E]" aria-hidden="true"></span>
                        <span>{{ $isPetugas ? 'Portal Petugas Samsat' : 'Portal Pemohon Layanan' }}</span>
                    </span>

                    @if ($isPetugas)
                        <span class="inline-flex items-center rounded-full border border-slate-200 bg-[#F7F9FB] px-3 py-1 text-xs font-semibold text-slate-700">
                            @if ($office)
                                [{{ $office->office_code }}] {{ $office->name }} — {{ $office->city }}
                            @else
                                Kantor belum ditugaskan
                            @endif
                        </span>
                    @endif
                </div>

                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-[#142B4F] sm:text-3xl">
                        Selamat datang kembali, {{ $user->name }}
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
                        @if ($isPetugas)
                            @if ($office)
                                Pantau ringkasan antrean verifikasi berkas, cek fisik bantuan, dan target SLA layanan pada kantor Samsat Anda.
                            @else
                                Akun petugas Anda belum ditugaskan ke kantor Samsat aktif. Hubungi administrator sistem untuk penempatan kantor.
                            @endif
                        @else
                            Kelola pengajuan mutasi kendaraan antar Samsat secara daring, mulai dari pemeriksaan dokumen hingga e-Fiskal ber-QR.
                        @endif
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a
                        href="{{ $primaryRoute }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        <span>{{ $primaryLabel }}</span>
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                        </svg>
                    </a>

                    @if ($isPetugas)
                        <a
                            href="{{ route('petugas.sla-log') }}"
                            class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-[#142B4F] shadow-xs transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                        >
                            Log Kinerja SLA
                        </a>
                    @else
                        <a
                            href="{{ route('pemohon.mutations.create') }}"
                            class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-[#142B4F] shadow-xs transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                        >
                            Ajukan Mutasi Baru
                        </a>
                    @endif
                </div>
            </div>

            <div class="hidden justify-end lg:col-span-4 lg:flex">
                <picture>
                    <source srcset="{{ asset('images/mascot-welcome.webp') }}" type="image/webp">
                    <img
                        src="{{ asset('images/mascot-welcome.png') }}"
                        alt="Maskot SELARAS menyambut pengguna portal"
                        class="h-44 w-auto object-contain"
                        loading="eager"
                    >
                </picture>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
        {{-- Banner Peringatan Prioritas --}}
        @if ($isPetugas && $stats['overdue'] > 0)
            <div role="status" class="flex flex-col gap-3 rounded-xl border border-[#F3C6C6] border-l-4 border-l-[#991B1B] bg-[#FDF2F2] p-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-0.5 text-sm">
                    <p class="font-bold text-[#991B1B]">
                        Terdapat {{ $stats['overdue'] }} pengajuan melewati batas SLA di kantor Anda.
                    </p>
                    <p class="text-[#142B4F]">
                        Segera prioritaskan pemeriksaan antrean melewati batas SLA untuk menjaga ketepatan waktu layanan.
                    </p>
                </div>
                <a
                    href="{{ $spotlightRoute }}"
                    class="inline-flex shrink-0 items-center justify-center rounded-lg bg-[#991B1B] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#7F1D1D] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                >
                    Tinjau Prioritas
                </a>
            </div>
        @elseif (! $isPetugas && $stats['urgent'] > 0)
            <div role="status" class="flex flex-col gap-3 rounded-xl border border-[#E6D3A3] border-l-4 border-l-[#92400E] bg-[#FAF4E6] p-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-0.5 text-sm">
                    <p class="font-bold text-[#92400E]">
                        Terdapat {{ $stats['urgent'] }} pengajuan yang memerlukan tindakan Anda.
                    </p>
                    <p class="text-[#142B4F]">
                        Lengkapi revisi dokumen atau selesaikan pembayaran PNBP melalui Virtual Account agar proses tetap berjalan.
                    </p>
                </div>
                <a
                    href="{{ $spotlightRoute }}"
                    class="inline-flex shrink-0 items-center justify-center rounded-lg bg-[#0F766E] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                >
                    Lanjutkan Pengajuan
                </a>
            </div>
        @endif

        {{-- Ringkasan Metrik Sesuai Peran --}}
        @if ($isPetugas)
            <section aria-label="Ringkasan antrean petugas" class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Mutasi Keluar</p>
                    <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#142B4F]">{{ $stats['keluar'] }}</p>
                </div>
                <div class="rounded-xl border border-[#CBD5E1] bg-white p-5 shadow-xs">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#1E3A5F]">Cek Fisik Bantuan</p>
                    <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#1E3A5F]">{{ $stats['bantuan'] }}</p>
                </div>
                <div class="rounded-xl border border-[#B8DDD0] bg-white p-5 shadow-xs">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#0F766E]">Mutasi Masuk</p>
                    <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#0F766E]">{{ $stats['masuk'] }}</p>
                </div>
                <div class="rounded-xl border p-5 shadow-xs {{ $stats['overdue'] > 0 ? 'border-[#F3C6C6] border-l-4 border-l-[#991B1B] bg-[#FDF2F2]' : 'border-slate-200 bg-white' }}">
                    <p class="text-xs font-bold uppercase tracking-wider {{ $stats['overdue'] > 0 ? 'text-[#991B1B]' : 'text-slate-600' }}">SLA Overdue</p>
                    <p class="mt-1.5 font-mono text-3xl font-extrabold {{ $stats['overdue'] > 0 ? 'text-[#991B1B]' : 'text-[#142B4F]' }}">{{ $stats['overdue'] }}</p>
                </div>
            </section>
        @else
            <section aria-label="Ringkasan pengajuan pemohon" class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Total Pengajuan</p>
                    <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#142B4F]">{{ $stats['total'] }}</p>
                </div>
                <div class="rounded-xl border border-[#CBD5E1] bg-white p-5 shadow-xs">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#1E3A5F]">Dalam Proses</p>
                    <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#1E3A5F]">{{ $stats['active'] }}</p>
                </div>
                <div class="rounded-xl border border-[#E6D3A3] bg-white p-5 shadow-xs">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#92400E]">Perlu Tindakan</p>
                    <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#92400E]">{{ $stats['urgent'] }}</p>
                </div>
                <div class="rounded-xl border border-[#B8DDD0] bg-white p-5 shadow-xs">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#0F5132]">Selesai</p>
                    <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#0F5132]">{{ $stats['completed'] }}</p>
                </div>
            </section>
        @endif

        {{-- Akses Cepat & Fokus Layanan --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Kolom Kiri: Akses Cepat Kerja --}}
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs lg:col-span-7">
                <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-4">
                    <div>
                        <h2 class="text-lg font-bold text-[#142B4F]">Akses Cepat Layanan</h2>
                        <p class="mt-0.5 text-sm text-slate-600">
                            {{ $isPetugas ? 'Pilih kategori antrean kerja kantor Anda.' : 'Pintasan utama untuk mengelola mutasi kendaraan.' }}
                        </p>
                    </div>
                </div>

                @if ($isPetugas)
                    <div class="mt-4 divide-y divide-slate-200">
                        <a
                            href="{{ route('petugas.dashboard', ['tab' => 'keluar']) }}"
                            class="flex items-center justify-between gap-4 py-4 transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                            <div>
                                <p class="text-sm font-bold text-[#142B4F]">Antrean Mutasi Keluar</p>
                                <p class="mt-0.5 text-xs text-slate-600">Verifikasi berkas awal dan penerbitan e-Fiskal asal.</p>
                            </div>
                            <span class="rounded-full border border-[#CBD5E1] bg-[#EEF3F8] px-3 py-1 font-mono text-xs font-bold text-[#1E3A5F]">
                                {{ $stats['keluar'] }}
                            </span>
                        </a>

                        <a
                            href="{{ route('petugas.dashboard', ['tab' => 'bantuan']) }}"
                            class="flex items-center justify-between gap-4 py-4 transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                            <div>
                                <p class="text-sm font-bold text-[#142B4F]">Cek Fisik Bantuan</p>
                                <p class="mt-0.5 text-xs text-slate-600">Validasi nomor rangka dan mesin kendaraan di Samsat pembantu.</p>
                            </div>
                            <span class="rounded-full border border-[#CBD5E1] bg-[#EEF3F8] px-3 py-1 font-mono text-xs font-bold text-[#1E3A5F]">
                                {{ $stats['bantuan'] }}
                            </span>
                        </a>

                        <a
                            href="{{ route('petugas.dashboard', ['tab' => 'masuk']) }}"
                            class="flex items-center justify-between gap-4 py-4 transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                            <div>
                                <p class="text-sm font-bold text-[#142B4F]">Antrean Mutasi Masuk</p>
                                <p class="mt-0.5 text-xs text-slate-600">Registrasi Samsat tujuan dan verifikasi pembayaran PNBP.</p>
                            </div>
                            <span class="rounded-full border border-[#B8DDD0] bg-[#ECF6F2] px-3 py-1 font-mono text-xs font-bold text-[#0F5132]">
                                {{ $stats['masuk'] }}
                            </span>
                        </a>

                        <a
                            href="{{ route('petugas.sla-log') }}"
                            class="flex items-center justify-between gap-4 py-4 transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                            <div>
                                <p class="text-sm font-bold text-[#142B4F]">Log Audit &amp; Kinerja SLA</p>
                                <p class="mt-0.5 text-xs text-slate-600">Pantau ketepatan waktu layanan dan ekspor laporan CSV.</p>
                            </div>
                            <span class="text-xs font-semibold text-[#0F766E]">Buka Log &rarr;</span>
                        </a>
                    </div>
                @else
                    <div class="mt-4 divide-y divide-slate-200">
                        <a
                            href="{{ route('pemohon.dashboard') }}"
                            class="flex items-center justify-between gap-4 py-4 transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                            <div>
                                <p class="text-sm font-bold text-[#142B4F]">Dashboard Pengajuan</p>
                                <p class="mt-0.5 text-xs text-slate-600">Lihat status berkas, jadwal cek fisik, VA PNBP, dan e-Fiskal.</p>
                            </div>
                            <span class="rounded-full border border-[#CBD5E1] bg-[#EEF3F8] px-3 py-1 font-mono text-xs font-bold text-[#1E3A5F]">
                                {{ $stats['total'] }}
                            </span>
                        </a>

                        <a
                            href="{{ route('pemohon.mutations.create') }}"
                            class="flex items-center justify-between gap-4 py-4 transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                            <div>
                                <p class="text-sm font-bold text-[#142B4F]">Ajukan Mutasi Baru</p>
                                <p class="mt-0.5 text-xs text-slate-600">Formulir 3 langkah dengan estimasi biaya PNBP transparan.</p>
                            </div>
                            <span class="text-xs font-semibold text-[#0F766E]">Mulai &rarr;</span>
                        </a>

                        <a
                            href="{{ route('profile.edit') }}"
                            class="flex items-center justify-between gap-4 py-4 transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                            <div>
                                <p class="text-sm font-bold text-[#142B4F]">Profil &amp; Keamanan Akun</p>
                                <p class="mt-0.5 text-xs text-slate-600">Kelola informasi kontak dan kata sandi akun Anda.</p>
                            </div>
                            <span class="text-xs font-semibold text-[#0F766E]">Kelola &rarr;</span>
                        </a>
                    </div>
                @endif
            </section>

            {{-- Kolom Kanan: Sorotan Berkas Prioritas / Terkini --}}
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs lg:col-span-5">
                <div class="border-b border-slate-200 pb-4">
                    <h2 class="text-lg font-bold text-[#142B4F]">
                        {{ $isPetugas ? 'Berkas Prioritas Antrean' : 'Pengajuan Terkini' }}
                    </h2>
                    <p class="mt-0.5 text-sm text-slate-600">
                        {{ $isPetugas ? 'Berkas dengan prioritas tenggat SLA terdekat.' : 'Ringkasan pengajuan paling relevan untuk ditindaklanjuti.' }}
                    </p>
                </div>

                @if ($featuredMutation !== null)
                    <div class="mt-5 space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-600">Kode Tracking</p>
                                <p class="mt-0.5 font-mono text-base font-extrabold text-[#142B4F]">
                                    {{ $featuredMutation->tracking_code }}
                                </p>
                            </div>
                            <span class="rounded-lg border border-slate-200 bg-[#F7F9FB] px-2.5 py-1 font-mono text-xs font-bold text-[#142B4F]">
                                {{ $featuredMutation->vehicle?->plate_number ?? '-' }}
                            </span>
                        </div>

                        <div class="rounded-lg border border-slate-200 bg-[#F7F9FB] p-3.5 text-xs leading-relaxed text-slate-700">
                            <p class="font-semibold text-[#142B4F]">
                                {{ $featuredMutation->vehicle?->brand_model ?? 'Kendaraan Mutasi' }}
                            </p>
                            <p class="mt-1 text-slate-600">
                                {{ $featuredMutation->originOffice?->name ?? '-' }} &rarr; {{ $featuredMutation->destOffice?->name ?? '-' }}
                            </p>
                        </div>

                        <x-status-badge
                            :status="$featuredMutation->status"
                            :sla-deadline="$featuredMutation->sla_deadline"
                            :show-sla="$isPetugas"
                        />

                        <div class="pt-2">
                            <a
                                href="{{ $spotlightRoute }}"
                                class="inline-flex w-full items-center justify-center rounded-lg bg-[#0F766E] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                            >
                                {{ $isPetugas ? 'Periksa Berkas Sekarang' : 'Lihat Detail Pengajuan' }}
                            </a>
                        </div>
                    </div>
                @else
                    <div class="mt-6 rounded-xl border border-dashed border-slate-200 bg-[#F7F9FB] p-6 text-center">
                        <p class="text-sm font-bold text-[#142B4F]">
                            {{ $isPetugas ? 'Tidak ada antrean aktif' : 'Belum ada pengajuan aktif' }}
                        </p>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                            {{ $isPetugas ? 'Seluruh antrean kantor Anda sedang bersih atau belum ada berkas masuk.' : 'Anda dapat memulai pengajuan mutasi baru atau memeriksa akun profil Anda.' }}
                        </p>
                        <a
                            href="{{ $isPetugas ? $primaryRoute : route('pemohon.mutations.create') }}"
                            class="mt-4 inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-[#142B4F] transition hover:bg-[#EEF3F8] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                        >
                            {{ $isPetugas ? 'Buka Antrean Petugas' : 'Ajukan Mutasi Baru' }}
                        </a>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-selaras-layout>
