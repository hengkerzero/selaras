@php
    use App\Support\SelarasFormatter;

    $spotlightRoute = $featuredMutation !== null
        ? route($isPetugas ? 'petugas.mutations.show' : 'pemohon.mutations.show', $featuredMutation->tracking_code)
        : $primaryRoute;
@endphp

<x-selaras-layout title="Selamat Datang">
    <x-slot name="header">
        <div
            x-data="{
                trackingCode: '',
                submitQuickVerify() {
                    const code = (this.trackingCode || '').trim().toUpperCase();
                    if (!code) {
                        $dispatch('selaras-toast', {
                            type: 'warning',
                            message: 'Masukkan kode lacak mutasi terlebih dahulu (contoh: MUT-2026-00119).'
                        });
                        return;
                    }
                    window.location.href = `/verifikasi/${encodeURIComponent(code)}`;
                }
            }"
            class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12"
        >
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
                                Pantau ringkasan antrean pemeriksaan berkas, cek fisik bantuan, dan batas waktu layanan pada kantor Samsat Anda.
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
                            Log Ketepatan Waktu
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

                @if (! $isPetugas)
                    <form @submit.prevent="submitQuickVerify()" class="max-w-lg pt-1">
                        <label for="welcome_tracking_code" class="sr-only">Lacak cepat kode verifikasi publik</label>
                        <div class="flex flex-col gap-2 rounded-xl border border-slate-200 bg-[#F7F9FB] p-1.5 focus-within:border-[#0F766E] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#0F766E] sm:flex-row">
                            <input
                                id="welcome_tracking_code"
                                name="tracking_code"
                                type="text"
                                x-model.trim="trackingCode"
                                placeholder="Lacak kode mutasi: MUT-2026-00119"
                                class="flex-1 border-0 bg-transparent px-3 py-2 font-mono text-sm font-semibold uppercase text-[#142B4F] placeholder:font-sans placeholder:font-normal placeholder:normal-case placeholder:text-slate-500 focus:outline-none focus:ring-0"
                            >
                            <button
                                type="submit"
                                class="shrink-0 rounded-lg bg-[#142B4F] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#0F223F] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2 sm:text-sm"
                            >
                                Lacak Berkas
                            </button>
                        </div>
                    </form>
                @endif
            </div>

            <div class="flex justify-center lg:col-span-4 lg:justify-end">
                <picture>
                    <source srcset="{{ asset('images/mascot-welcome.webp') }}" type="image/webp">
                    <img
                        src="{{ asset('images/mascot-welcome.png') }}"
                        alt="Maskot SELARAS menyambut pengguna portal"
                        class="h-auto w-32 object-contain sm:w-40 lg:w-44"
                        loading="eager"
                    >
                </picture>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
        {{-- Banner Peringatan Prioritas --}}
        @if ($isPetugas && $stats['overdue'] > 0)
            <div role="status" class="flex flex-col gap-3 rounded-xl border border-[#F3C6C6] border-l-4 border-l-[#991B1B] bg-[#FDF2F2] p-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-0.5 text-sm">
                    <p class="font-bold text-[#991B1B]">
                        Terdapat {{ $stats['overdue'] }} pengajuan melewati batas waktu di kantor Anda.
                    </p>
                    <p class="text-[#142B4F]">
                        Segera prioritaskan pemeriksaan antrean yang melewati batas waktu untuk menjaga ketepatan layanan.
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

        {{-- Ringkasan Metrik Sesuai Peran (Klik untuk Navigasi Langsung) --}}
        @if ($isPetugas)
            <section aria-label="Ringkasan antrean petugas" class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <a href="{{ route('petugas.dashboard', ['tab' => 'keluar']) }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Mutasi Keluar</p>
                    <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#142B4F]">{{ $stats['keluar'] }}</p>
                </a>
                <a href="{{ route('petugas.dashboard', ['tab' => 'bantuan']) }}" class="rounded-xl border border-[#CBD5E1] bg-white p-5 shadow-xs transition hover:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#1E3A5F]">Cek Fisik Bantuan</p>
                    <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#1E3A5F]">{{ $stats['bantuan'] }}</p>
                </a>
                <a href="{{ route('petugas.dashboard', ['tab' => 'masuk']) }}" class="rounded-xl border border-[#B8DDD0] bg-white p-5 shadow-xs transition hover:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#0F766E]">Mutasi Masuk</p>
                    <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#0F766E]">{{ $stats['masuk'] }}</p>
                </a>
                <a href="{{ $spotlightRoute }}" class="rounded-xl border p-5 shadow-xs transition hover:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2 {{ $stats['overdue'] > 0 ? 'border-[#F3C6C6] border-l-4 border-l-[#991B1B] bg-[#FDF2F2]' : 'border-slate-200 bg-white' }}">
                    <p class="text-xs font-bold uppercase tracking-wider {{ $stats['overdue'] > 0 ? 'text-[#991B1B]' : 'text-slate-600' }}">Melewati Batas Waktu</p>
                    <p class="mt-1.5 font-mono text-3xl font-extrabold {{ $stats['overdue'] > 0 ? 'text-[#991B1B]' : 'text-[#142B4F]' }}">{{ $stats['overdue'] }}</p>
                </a>
            </section>
        @else
            <section aria-label="Ringkasan pengajuan pemohon" class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <a href="{{ route('pemohon.dashboard') }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Total Pengajuan</p>
                    <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#142B4F]">{{ $stats['total'] }}</p>
                </a>
                <a href="{{ route('pemohon.dashboard') }}" class="rounded-xl border border-[#CBD5E1] bg-white p-5 shadow-xs transition hover:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#1E3A5F]">Dalam Proses</p>
                    <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#1E3A5F]">{{ $stats['active'] }}</p>
                </a>
                <a href="{{ $spotlightRoute }}" class="rounded-xl border border-[#E6D3A3] bg-white p-5 shadow-xs transition hover:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#92400E]">Perlu Tindakan</p>
                    <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#92400E]">{{ $stats['urgent'] }}</p>
                </a>
                <a href="{{ route('pemohon.dashboard') }}" class="rounded-xl border border-[#B8DDD0] bg-white p-5 shadow-xs transition hover:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#0F5132]">Selesai</p>
                    <p class="mt-1.5 font-mono text-3xl font-extrabold text-[#0F5132]">{{ $stats['completed'] }}</p>
                </a>
            </section>
        @endif

        {{-- Workspace Utama 2 Kolom (7:5) --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Kolom Kiri (lg:col-span-7): Akses Cepat Kompak + Daftar Terbaru / Panduan 4 Tahap --}}
            <div class="space-y-6 lg:col-span-7">
                {{-- Akses Cepat Kompak (Grid 2x2) --}}
                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                    <div class="border-b border-slate-200 pb-4">
                        <h2 class="text-lg font-bold text-[#142B4F]">Akses Cepat Layanan</h2>
                        <p class="mt-0.5 text-sm text-slate-600">
                            {{ $isPetugas ? 'Pintasan antrean kerja dan catatan ketepatan waktu kantor Anda.' : 'Pintasan utama untuk mengelola proses mutasi kendaraan.' }}
                        </p>
                    </div>

                    @if ($isPetugas)
                        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <a
                                href="{{ route('petugas.dashboard', ['tab' => 'keluar']) }}"
                                class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-[#F7F9FB] p-4 transition hover:border-[#0F766E] hover:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                            >
                                <div>
                                    <p class="text-sm font-bold text-[#142B4F]">Antrean Mutasi Keluar</p>
                                    <p class="mt-0.5 text-xs text-slate-600">Verifikasi awal &amp; e-Fiskal</p>
                                </div>
                                <span class="rounded-full border border-[#CBD5E1] bg-[#EEF3F8] px-2.5 py-0.5 font-mono text-xs font-bold text-[#1E3A5F]">
                                    {{ $stats['keluar'] }}
                                </span>
                            </a>

                            <a
                                href="{{ route('petugas.dashboard', ['tab' => 'bantuan']) }}"
                                class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-[#F7F9FB] p-4 transition hover:border-[#0F766E] hover:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                            >
                                <div>
                                    <p class="text-sm font-bold text-[#142B4F]">Cek Fisik Bantuan</p>
                                    <p class="mt-0.5 text-xs text-slate-600">Validasi gesek rangka</p>
                                </div>
                                <span class="rounded-full border border-[#CBD5E1] bg-[#EEF3F8] px-2.5 py-0.5 font-mono text-xs font-bold text-[#1E3A5F]">
                                    {{ $stats['bantuan'] }}
                                </span>
                            </a>

                            <a
                                href="{{ route('petugas.dashboard', ['tab' => 'masuk']) }}"
                                class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-[#F7F9FB] p-4 transition hover:border-[#0F766E] hover:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                            >
                                <div>
                                    <p class="text-sm font-bold text-[#142B4F]">Antrean Mutasi Masuk</p>
                                    <p class="mt-0.5 text-xs text-slate-600">Registrasi &amp; validasi bayar</p>
                                </div>
                                <span class="rounded-full border border-[#B8DDD0] bg-[#ECF6F2] px-2.5 py-0.5 font-mono text-xs font-bold text-[#0F5132]">
                                    {{ $stats['masuk'] }}
                                </span>
                            </a>

                            <a
                                href="{{ route('petugas.sla-log') }}"
                                class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-[#F7F9FB] p-4 transition hover:border-[#0F766E] hover:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                            >
                                <div>
                                    <p class="text-sm font-bold text-[#142B4F]">Catatan Ketepatan Waktu</p>
                                    <p class="mt-0.5 text-xs text-slate-600">Pantau log &amp; ekspor CSV</p>
                                </div>
                                <span class="text-xs font-semibold text-[#0F766E]">&rarr;</span>
                            </a>
                        </div>
                    @else
                        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <a
                                href="{{ route('pemohon.dashboard') }}"
                                class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-[#F7F9FB] p-4 transition hover:border-[#0F766E] hover:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                            >
                                <div>
                                    <p class="text-sm font-bold text-[#142B4F]">Daftar Pengajuan</p>
                                    <p class="mt-0.5 text-xs text-slate-600">Pantau berkas, VA, &amp; e-Fiskal</p>
                                </div>
                                <span class="rounded-full border border-[#CBD5E1] bg-[#EEF3F8] px-2.5 py-0.5 font-mono text-xs font-bold text-[#1E3A5F]">
                                    {{ $stats['total'] }}
                                </span>
                            </a>

                            <a
                                href="{{ route('pemohon.mutations.create') }}"
                                class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-[#F7F9FB] p-4 transition hover:border-[#0F766E] hover:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                            >
                                <div>
                                    <p class="text-sm font-bold text-[#142B4F]">Ajukan Mutasi Baru</p>
                                    <p class="mt-0.5 text-xs text-slate-600">Formulir 3 langkah daring</p>
                                </div>
                                <span class="text-xs font-semibold text-[#0F766E]">&rarr;</span>
                            </a>

                            <a
                                href="{{ route('profile.edit') }}"
                                class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-[#F7F9FB] p-4 transition hover:border-[#0F766E] hover:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                            >
                                <div>
                                    <p class="text-sm font-bold text-[#142B4F]">Profil &amp; Keamanan</p>
                                    <p class="mt-0.5 text-xs text-slate-600">Ubah kontak &amp; kata sandi</p>
                                </div>
                                <span class="text-xs font-semibold text-[#0F766E]">&rarr;</span>
                            </a>

                            <a
                                href="{{ url('/#transparansi-pnbp') }}"
                                class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-[#F7F9FB] p-4 transition hover:border-[#0F766E] hover:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                            >
                                <div>
                                    <p class="text-sm font-bold text-[#142B4F]">Kalkulator PNBP</p>
                                    <p class="mt-0.5 text-xs text-slate-600">Simulasi biaya PP 76/2020</p>
                                </div>
                                <span class="text-xs font-semibold text-[#0F766E]">&rarr;</span>
                            </a>
                        </div>
                    @endif
                </section>

                {{-- Daftar Pengajuan / Antrean Terkini ATAU Panduan Alur 4 Tahap --}}
                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                    @if ($recentMutations->isNotEmpty())
                        <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-4">
                            <div>
                                <h2 class="text-lg font-bold text-[#142B4F]">
                                    {{ $isPetugas ? 'Daftar Antrean Prioritas' : 'Pengajuan Mutasi Terbaru' }}
                                </h2>
                                <p class="mt-0.5 text-sm text-slate-600">
                                    {{ $isPetugas ? 'Hingga 4 berkas paling mendesak di antrean kantor Anda.' : 'Hingga 4 permohonan terakhir beserta status terbarunya.' }}
                                </p>
                            </div>
                            <a
                                href="{{ $primaryRoute }}"
                                class="shrink-0 text-xs font-semibold text-[#0F766E] hover:underline focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                            >
                                Lihat Semua &rarr;
                            </a>
                        </div>

                        <div class="mt-4 divide-y divide-slate-200">
                            @foreach ($recentMutations as $item)
                                @php
                                    $itemUrl = route($isPetugas ? 'petugas.mutations.show' : 'pemohon.mutations.show', $item->tracking_code);
                                @endphp
                                <a
                                    href="{{ $itemUrl }}"
                                    class="flex flex-col gap-3 py-3.5 transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E] sm:flex-row sm:items-center sm:justify-between"
                                >
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="font-mono text-sm font-extrabold text-[#142B4F]">
                                                {{ $item->tracking_code }}
                                            </span>
                                            <span class="rounded border border-slate-200 bg-[#F7F9FB] px-2 py-0.5 font-mono text-[11px] font-bold text-slate-700">
                                                {{ $item->vehicle?->plate_number ?? '-' }}
                                            </span>
                                        </div>
                                        <p class="mt-1 truncate text-xs text-slate-600">
                                            {{ $item->originOffice?->name ?? '-' }} &rarr; {{ $item->destOffice?->name ?? '-' }}
                                        </p>
                                    </div>

                                    <x-status-badge
                                        :status="$item->status"
                                        :sla-deadline="$item->sla_deadline"
                                        :show-sla="$isPetugas"
                                    />
                                </a>
                            @endforeach
                        </div>
                    @elseif (! $isPetugas)
                        <div class="border-b border-slate-200 pb-4">
                            <h2 class="text-lg font-bold text-[#142B4F]">Panduan 4 Tahap Mutasi Tanpa Pulang Kampung</h2>
                            <p class="mt-0.5 text-sm text-slate-600">
                                Belum ada pengajuan aktif. Ikuti 4 langkah ringkas ini untuk memulai mutasi secara daring.
                            </p>
                        </div>

                        <ol class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <li class="rounded-xl border border-slate-200 bg-[#F7F9FB] p-4">
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#142B4F] font-mono text-xs font-bold text-white">01</span>
                                <h3 class="mt-2.5 text-sm font-bold text-[#142B4F]">Ajukan &amp; Unggah Berkas</h3>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">Isi rute Samsat dan unggah KTP, STNK, BPKB secara daring.</p>
                            </li>
                            <li class="rounded-xl border border-slate-200 bg-[#F7F9FB] p-4">
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#142B4F] font-mono text-xs font-bold text-white">02</span>
                                <h3 class="mt-2.5 text-sm font-bold text-[#142B4F]">Cek Fisik Bantuan</h3>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">Bawa unit ke Samsat kota domisili tanpa perlu pulang kampung.</p>
                            </li>
                            <li class="rounded-xl border border-slate-200 bg-[#F7F9FB] p-4">
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#0F766E] font-mono text-xs font-bold text-white">03</span>
                                <h3 class="mt-2.5 text-sm font-bold text-[#142B4F]">e-Fiskal &amp; Bayar VA</h3>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">Unduh Surat Jalan 30 hari &amp; lunasi PNBP via 1 nomor VA.</p>
                            </li>
                            <li class="rounded-xl border border-slate-200 bg-[#F7F9FB] p-4">
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#0F766E] font-mono text-xs font-bold text-white">04</span>
                                <h3 class="mt-2.5 text-sm font-bold text-[#142B4F]">Ambil Pelat Baru</h3>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">Tukarkan dokumen &amp; pelat fisik lama di Samsat Tujuan.</p>
                            </li>
                        </ol>
                    @else
                        <div class="border-b border-slate-200 pb-4">
                            <h2 class="text-lg font-bold text-[#142B4F]">Status Antrean Kantor</h2>
                            <p class="mt-0.5 text-sm text-slate-600">
                                Tidak ada berkas tertunda pada antrean aktif kantor Anda saat ini.
                            </p>
                        </div>

                        <div class="mt-4 flex flex-col items-start justify-between gap-4 rounded-xl border border-dashed border-slate-200 bg-[#F7F9FB] p-5 sm:flex-row sm:items-center">
                            <p class="text-xs leading-relaxed text-slate-600">
                                Seluruh antrean Mutasi Keluar, Cek Fisik Bantuan, dan Mutasi Masuk berada dalam kondisi bersih.
                            </p>
                            <a
                                href="{{ route('petugas.sla-log') }}"
                                class="shrink-0 rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-[#142B4F] transition hover:bg-[#EEF3F8] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                            >
                                Lihat Catatan Ketepatan Waktu
                            </a>
                        </div>
                    @endif
                </section>
            </div>

            {{-- Kolom Kanan (lg:col-span-5): Sorotan Berkas Prioritas + Panel Utilitas Peran --}}
            <div class="space-y-6 lg:col-span-5">
                @if ($featuredMutation !== null)
                    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                        <div class="border-b border-slate-200 pb-4">
                            <h2 class="text-lg font-bold text-[#142B4F]">
                                {{ $isPetugas ? 'Berkas Prioritas Antrean' : 'Pengajuan Terkini' }}
                            </h2>
                            <p class="mt-0.5 text-sm text-slate-600">
                                {{ $isPetugas ? 'Berkas dengan prioritas batas waktu terdekat.' : 'Ringkasan pengajuan paling relevan untuk ditindaklanjuti.' }}
                            </p>
                        </div>

                        <div class="mt-5 space-y-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-600">Kode Lacak</p>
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
                    </section>
                @endif

                @if ($isPetugas)
                    {{-- Panel Referensi Batas Waktu Kantor (Khusus Petugas) --}}
                    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                        <div class="border-b border-slate-200 pb-4">
                            <h2 class="text-lg font-bold text-[#142B4F]">Standar Batas Waktu Layanan Kantor</h2>
                            <p class="mt-0.5 text-sm text-slate-600">
                                Acuan batas waktu pemrosesan untuk menjaga ketepatan layanan.
                            </p>
                        </div>

                        <dl class="mt-4 space-y-3 text-xs">
                            <div class="flex items-center justify-between gap-3 rounded-lg border border-slate-200 bg-[#F7F9FB] px-3.5 py-2.5">
                                <dt class="font-semibold text-[#142B4F]">Verifikasi Berkas, e-Fiskal, &amp; Registrasi</dt>
                                <dd class="shrink-0 rounded-full border border-[#CBD5E1] bg-[#EEF3F8] px-2.5 py-0.5 font-mono font-bold text-[#1E3A5F]">
                                    {{ $slaTargets['verifikasi'] }}
                                </dd>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-lg border border-slate-200 bg-[#F7F9FB] px-3.5 py-2.5">
                                <dt class="font-semibold text-[#142B4F]">Verifikasi Pembayaran PNBP</dt>
                                <dd class="shrink-0 rounded-full border border-[#B8DDD0] bg-[#ECF6F2] px-2.5 py-0.5 font-mono font-bold text-[#0F5132]">
                                    {{ $slaTargets['bayar'] }}
                                </dd>
                            </div>
                            <div class="rounded-lg border border-[#E6D3A3] border-l-4 border-l-[#92400E] bg-[#FAF4E6] px-3.5 py-2.5 text-[#142B4F]">
                                <strong class="text-[#92400E]">Waktu Layanan Dijeda:</strong>
                                <span class="mt-0.5 block text-slate-700">{{ $slaTargets['jeda'] }}.</span>
                            </div>
                        </dl>

                        <div class="mt-5 flex flex-wrap gap-2.5">
                            <a
                                href="{{ route('petugas.sla-log') }}"
                                class="inline-flex flex-1 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-[#142B4F] transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                            >
                                Lihat Catatan Waktu
                            </a>
                            <a
                                href="{{ route('petugas.sla-log.export') }}"
                                class="inline-flex flex-1 items-center justify-center rounded-lg bg-[#142B4F] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#0F223F] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                            >
                                Ekspor CSV
                            </a>
                        </div>
                    </section>
                @else
                    {{-- Panel Kesiapan Berkas & Acuan Tarif PNBP (Khusus Pemohon) --}}
                    <section id="tarif-pnbp-beranda" class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                        <div class="flex items-center justify-between gap-2 border-b border-slate-200 pb-4">
                            <div>
                                <h2 class="text-lg font-bold text-[#142B4F]">Kesiapan Berkas &amp; Tarif PNBP</h2>
                                <p class="mt-0.5 text-sm text-slate-600">
                                    PNBP (Penerimaan Negara Bukan Pajak) tetap sesuai PP No. 76/2020.
                                </p>
                            </div>
                            <span class="shrink-0 rounded-full border border-[#B8DDD0] bg-[#ECF6F2] px-2.5 py-0.5 text-[11px] font-bold text-[#0F5132]">
                                Bea Balik Nama Rp0
                            </span>
                        </div>

                        <div class="mt-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Checklist Kesiapan Berkas</p>
                            <ul class="mt-2 grid grid-cols-2 gap-2 text-xs font-semibold text-[#142B4F]">
                                <li class="rounded-lg border border-slate-200 bg-[#F7F9FB] px-3 py-2">KTP Pemilik</li>
                                <li class="rounded-lg border border-slate-200 bg-[#F7F9FB] px-3 py-2">STNK Asli</li>
                                <li class="rounded-lg border border-slate-200 bg-[#F7F9FB] px-3 py-2">BPKB Kendaraan</li>
                                <li class="rounded-lg border border-slate-200 bg-[#F7F9FB] px-3 py-2">Kuitansi (Balik Nama)</li>
                            </ul>
                        </div>

                        <div class="mt-4 space-y-2">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Acuan Tarif Tetap Pembayaran Terpadu</p>
                            @foreach ($referenceTariffs as $tariff)
                                <div class="flex items-center justify-between gap-3 rounded-lg border border-slate-200 bg-[#F7F9FB] px-3.5 py-2.5 text-xs">
                                    <div>
                                        <p class="font-bold text-[#142B4F]">{{ $tariff['label'] }}</p>
                                        <p class="mt-0.5 text-slate-600">
                                            Asal {{ SelarasFormatter::rupiah($tariff['asal']) }} • Tujuan {{ SelarasFormatter::rupiah($tariff['tujuan']) }}
                                        </p>
                                    </div>
                                    <span class="font-mono text-sm font-extrabold text-[#0F766E]">
                                        {{ SelarasFormatter::rupiah($tariff['total']) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <p class="mt-3 text-[11px] leading-relaxed text-slate-600">
                            Di luar PNBP tetap, biaya daerah (PKB/opsen &amp; SWDKLLJ/Jasa Raharja) ditetapkan terpisah saat registrasi di Samsat Tujuan.
                        </p>
                    </section>
                @endif
            </div>
        </div>

        {{-- Linimasa Aktivitas & Riwayat Layanan Terbaru --}}
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex flex-col gap-2 border-b border-slate-200 pb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-[#142B4F]">Aktivitas &amp; Riwayat Layanan Terbaru</h2>
                    <p class="mt-0.5 text-sm text-slate-600">
                        {{ $isPetugas ? 'Pembaruan audit dan transisi tahap terbaru di lingkup kantor Anda.' : 'Catatan transisi status terbaru dari pengajuan mutasi Anda.' }}
                    </p>
                </div>
                <a
                    href="{{ $isPetugas ? route('petugas.sla-log') : route('pemohon.dashboard') }}"
                    class="text-xs font-semibold text-[#0F766E] hover:underline focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                >
                    {{ $isPetugas ? 'Buka Catatan Ketepatan Waktu →' : 'Lihat Semua Pengajuan →' }}
                </a>
            </div>

            @if ($recentLogs->isNotEmpty())
                <ol class="mt-4 divide-y divide-slate-200">
                    @foreach ($recentLogs as $log)
                        @php
                            $logRoute = route($isPetugas ? 'petugas.mutations.show' : 'pemohon.mutations.show', $log->tracking_code);
                            $toConfig = SelarasFormatter::statusConfig($log->status_to);
                        @endphp
                        <li class="flex flex-col gap-2 py-3.5 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a
                                        href="{{ $logRoute }}"
                                        class="font-mono text-xs font-extrabold text-[#142B4F] hover:text-[#0F766E] hover:underline focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                                    >
                                        {{ $log->tracking_code }}
                                    </a>
                                    <span class="rounded-full border px-2 py-0.5 text-[11px] font-semibold {{ $toConfig['badge_classes'] }}">
                                        {{ $toConfig['label'] }}
                                    </span>
                                    @if ($log->is_sla_overdue)
                                        <span class="rounded-full border border-[#F3C6C6] bg-[#FDF2F2] px-2 py-0.5 text-[11px] font-semibold text-[#991B1B]">
                                            Melewati Batas Waktu
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-1 text-sm font-semibold text-[#142B4F]">{{ $log->title }}</p>
                                @if ($log->description)
                                    <p class="mt-0.5 text-xs text-slate-600">{{ $log->description }}</p>
                                @endif
                            </div>

                            <span class="shrink-0 text-xs font-medium text-slate-600">
                                {{ $log->created_at?->diffForHumans() ?? 'Baru saja' }}
                            </span>
                        </li>
                    @endforeach
                </ol>
            @else
                <div class="mt-4 flex flex-col items-start justify-between gap-3 rounded-xl border border-dashed border-slate-200 bg-[#F7F9FB] p-4 sm:flex-row sm:items-center">
                    <p class="text-xs leading-relaxed text-slate-600">
                        Belum ada catatan aktivitas transisi terbaru. Riwayat verifikasi, cek fisik, dan pembayaran akan tercatat otomatis di sini.
                    </p>
                    <a
                        href="{{ $isPetugas ? $primaryRoute : route('pemohon.mutations.create') }}"
                        class="shrink-0 rounded-lg bg-[#0F766E] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        {{ $isPetugas ? 'Buka Antrean Petugas' : 'Ajukan Mutasi Baru' }}
                    </a>
                </div>
            @endif
        </section>
    </div>
</x-selaras-layout>
