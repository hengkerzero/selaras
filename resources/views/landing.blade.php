{{-- Halaman publik utama SELARAS: hero, cek tracking cepat, ringkasan SLA, alur 4 langkah, & kalkulator PNBP --}}
<x-selaras-layout title="Beranda">
    @php
        $dashboardUrl = route('login');
        if (auth()->check()) {
            $isPetugas = (auth()->user()->role ?? null) === 'petugas_samsat';
            if ($isPetugas && \Illuminate\Support\Facades\Route::has('petugas.dashboard')) {
                $dashboardUrl = route('petugas.dashboard');
            } elseif (! $isPetugas && \Illuminate\Support\Facades\Route::has('pemohon.dashboard')) {
                $dashboardUrl = route('pemohon.dashboard');
            } elseif (\Illuminate\Support\Facades\Route::has('dashboard')) {
                $dashboardUrl = route('dashboard');
            }
        }
    @endphp

    {{-- 1. Hero Branding & Form Cek Tracking Cepat --}}
    <section class="bg-selaras-navy text-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-selaras-navy-light px-3 py-1 text-xs font-semibold tracking-wide text-slate-100">
                        Smart Governance • Layanan Mutasi Lintas Provinsi
                    </span>

                    <h1 class="mt-4 text-3xl font-bold tracking-tight text-white sm:text-4xl lg:text-5xl">
                        SELARAS — Sentral Layanan Registrasi &amp; Mutasi Antar Samsat
                    </h1>

                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-200 sm:text-lg">
                        Urus mutasi kendaraan lintas provinsi tanpa perlu membawa kendaraan kembali ke daerah asal.
                        Dilengkapi Cek Fisik Bantuan, e-Fiskal &amp; Surat Jalan ber-QR Code, pembayaran Single-Billing PNBP, dan audit SLA transparan.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        @auth
                            <a
                                href="{{ $dashboardUrl }}"
                                class="inline-flex items-center justify-center rounded-lg bg-white px-5 py-3 text-sm font-semibold text-selaras-navy shadow-sm transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-selaras-navy"
                            >
                                Buka Dashboard Saya
                            </a>
                        @else
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex items-center justify-center rounded-lg bg-white px-5 py-3 text-sm font-semibold text-selaras-navy shadow-sm transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-selaras-navy"
                            >
                                Daftar &amp; Ajukan Mutasi
                            </a>
                        @endauth

                        <a
                            href="#kalkulator-pnbp"
                            class="inline-flex items-center justify-center rounded-lg border border-white/30 bg-selaras-navy-light/70 px-5 py-3 text-sm font-semibold text-white transition hover:bg-selaras-navy-light focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-selaras-navy"
                        >
                            Hitung Estimasi PNBP
                        </a>
                    </div>
                </div>

                {{-- Kartu Pencarian Cepat Kode Tracking (/verifikasi/{code}) --}}
                <div class="lg:col-span-5">
                    <div
                        x-data="{
                            code: '',
                            submitTracking() {
                                const cleaned = this.code.trim().toUpperCase();
                                if (!cleaned) {
                                    if (typeof window.selarasToast === 'function') {
                                        window.selarasToast('Masukkan kode tracking terlebih dahulu (contoh: MUT-2026-00142).', 'warning');
                                    }
                                    return;
                                }
                                window.location.href = '/verifikasi/' + encodeURIComponent(cleaned);
                            }
                        }"
                        class="rounded-2xl border border-slate-200 bg-white p-6 text-slate-900 shadow-xl"
                    >
                        <h2 class="text-lg font-bold text-slate-900">
                            Cek Status &amp; Verifikasi Dokumen
                        </h2>
                        <p class="mt-1 text-sm text-slate-600">
                            Lacak progres mutasi atau verifikasi keabsahan Surat Jalan &amp; e-Fiskal tanpa login.
                        </p>

                        <form @submit.prevent="submitTracking" class="mt-5 space-y-4">
                            <div>
                                <label for="tracking_code" class="block text-sm font-semibold text-slate-800">
                                    Kode Tracking Mutasi
                                </label>
                                <input
                                    id="tracking_code"
                                    name="tracking_code"
                                    type="text"
                                    x-model="code"
                                    autocomplete="off"
                                    placeholder="Contoh: MUT-2026-00142"
                                    class="mt-1.5 block w-full rounded-lg border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium uppercase tracking-wide text-slate-900 placeholder-slate-400 shadow-sm focus:border-selaras-navy focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                                />
                            </div>

                            <button
                                type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-selaras-navy px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-selaras-navy-dark focus:outline-none focus:ring-2 focus:ring-selaras-navy focus:ring-offset-2"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                                <span>Lacak &amp; Verifikasi Sekarang</span>
                            </button>
                        </form>

                        <p class="mt-3 text-xs text-slate-500">
                            Data pribadi pemilik kendaraan disamarkan otomatis pada halaman verifikasi publik.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Ringkasan Statistik Kepatuhan SLA Publik --}}
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-600">
                        Kepatuhan SLA Publik
                    </p>
                    @if ($slaStats['has_live_data'])
                        <p class="mt-2 text-2xl font-bold text-emerald-700">
                            {{ $slaStats['compliance_rate'] }}%
                        </p>
                        <p class="mt-1 text-xs text-slate-600">
                            {{ $slaStats['on_time_count'] }}/{{ $slaStats['total_evaluated'] }} tahap selesai tepat waktu
                        </p>
                    @else
                        <p class="mt-2 text-2xl font-bold text-selaras-navy">
                            Standar SLA
                        </p>
                        <p class="mt-1 text-xs text-slate-600">
                            Audit kepatuhan otomatis aktif saat transaksi berjalan
                        </p>
                    @endif
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-600">
                        Target Verifikasi &amp; e-Fiskal
                    </p>
                    <p class="mt-2 text-2xl font-bold text-selaras-navy">
                        {{ $slaStats['target_sla_verifikasi'] }}
                    </p>
                    <p class="mt-1 text-xs text-slate-600">
                        Batas SLA pemeriksaan berkas, cabut berkas, &amp; penerbitan VA
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-600">
                        Target Validasi Pembayaran
                    </p>
                    <p class="mt-2 text-2xl font-bold text-selaras-navy">
                        {{ $slaStats['target_sla_bayar'] }}
                    </p>
                    <p class="mt-1 text-xs text-slate-600">
                        Verifikasi bukti bayar Single-Billing VA di Samsat Tujuan
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-600">
                        {{ $slaStats['completed_mutations'] > 0 ? 'Mutasi Selesai' : 'Jaringan Samsat' }}
                    </p>
                    <p class="mt-2 text-2xl font-bold text-selaras-navy">
                        {{ $slaStats['completed_mutations'] > 0 ? $slaStats['completed_mutations'] : $slaStats['connected_offices'].' Kantor' }}
                    </p>
                    <p class="mt-1 text-xs text-slate-600">
                        Skema 1-kantor-3-fungsi untuk mutasi keluar, bantuan, &amp; masuk
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Alur Mutasi 4 Langkah --}}
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <h2 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Alur Mutasi 4 Langkah Tanpa Pulang Kampung
            </h2>
            <p class="mt-2 text-sm text-slate-600 sm:text-base">
                Seluruh proses terdokumentasi secara berurutan dengan status real-time dan perlindungan akses antar-kantor.
            </p>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-4">
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-selaras-navy text-sm font-bold text-white">
                    1
                </span>
                <h3 class="mt-4 text-base font-bold text-slate-900">Ajukan &amp; Unggah Berkas</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                    Pilih Samsat Asal, Bantuan, &amp; Tujuan lalu unggah KTP, STNK, BPKB, serta Kuitansi jika balik nama.
                </p>
            </article>

            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-selaras-navy text-sm font-bold text-white">
                    2
                </span>
                <h3 class="mt-4 text-base font-bold text-slate-900">Cek Fisik Bantuan</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                    Bawa kendaraan ke Samsat Bantuan terdekat. Nomor rangka &amp; mesin dikunci hash SHA-256.
                </p>
            </article>

            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-selaras-navy text-sm font-bold text-white">
                    3
                </span>
                <h3 class="mt-4 text-base font-bold text-slate-900">e-Fiskal &amp; Surat Jalan QR</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                    Samsat Asal menerbitkan e-Fiskal &amp; Surat Jalan Sementara (30 hari) dengan QR verifikasi publik.
                </p>
            </article>

            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-selaras-navy text-sm font-bold text-white">
                    4
                </span>
                <h3 class="mt-4 text-base font-bold text-slate-900">Single-Billing VA &amp; Ambil</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                    Bayar PNBP terpadu, dapatkan pelat baru, lalu tukarkan dokumen lama di Samsat Tujuan.
                </p>
            </article>
        </div>
    </section>

    {{-- 4. Kalkulator Transparansi PNBP Interaktif (dipisah ke partial agar mudah dipelihara) --}}
    @include('partials.pnbp-calculator', ['pnbpTariffs' => $pnbpTariffs])
</x-selaras-layout>
