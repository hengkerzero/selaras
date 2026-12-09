{{-- Kalkulator Transparansi PNBP Interaktif (Alpine.js < 100 ms tanpa reload) --}}
<section id="kalkulator-pnbp" class="border-t border-slate-200 bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                PP No. 76 Tahun 2020 &amp; UU No. 1 Tahun 2022 (UU HKPD)
            </span>
            <h2 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Kalkulator Transparansi PNBP Single-Billing
            </h2>
            <p class="mt-2 text-sm text-slate-600 sm:text-base">
                Simulasikan rincian alokasi PNBP tetap antara Kas Samsat Asal dan Kas Samsat Tujuan secara instan.
            </p>
        </div>

        <div
            x-data="{
                category: 'roda_2_3',
                mutationType: 'pindah_domisili',
                tariffs: @js($pnbpTariffs),
                get current() {
                    return this.tariffs[this.category] ?? this.tariffs.roda_2_3;
                },
                formatRupiah(amount) {
                    const value = Math.round(Number(amount || 0));
                    return 'Rp' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                }
            }"
            class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12"
        >
            {{-- Panel Pilihan Kategori Kendaraan & Jenis Mutasi --}}
            <div class="space-y-6 rounded-2xl border border-slate-200 bg-slate-50 p-6 lg:col-span-5">
                <fieldset>
                    <legend class="text-sm font-bold text-slate-900">
                        1. Kategori Kendaraan
                    </legend>
                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-1">
                        <label
                            for="calc_roda_2_3"
                            :class="category === 'roda_2_3' ? 'border-selaras-navy bg-white ring-2 ring-selaras-navy' : 'border-slate-300 bg-white hover:border-slate-400'"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                        >
                            <input
                                id="calc_roda_2_3"
                                type="radio"
                                name="vehicle_category"
                                value="roda_2_3"
                                x-model="category"
                                class="mt-1 h-4 w-4 border-slate-300 text-selaras-navy focus:ring-2 focus:ring-selaras-navy"
                            />
                            <div>
                                <span class="block text-sm font-semibold text-slate-900">Roda 2 / Roda 3</span>
                                <span class="block text-xs text-slate-600">Sepeda motor, skuter, atau kendaraan roda tiga</span>
                            </div>
                        </label>

                        <label
                            for="calc_roda_4_plus"
                            :class="category === 'roda_4_plus' ? 'border-selaras-navy bg-white ring-2 ring-selaras-navy' : 'border-slate-300 bg-white hover:border-slate-400'"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                        >
                            <input
                                id="calc_roda_4_plus"
                                type="radio"
                                name="vehicle_category"
                                value="roda_4_plus"
                                x-model="category"
                                class="mt-1 h-4 w-4 border-slate-300 text-selaras-navy focus:ring-2 focus:ring-selaras-navy"
                            />
                            <div>
                                <span class="block text-sm font-semibold text-slate-900">Roda 4 atau Lebih</span>
                                <span class="block text-xs text-slate-600">Mobil penumpang, niaga, atau kendaraan roda 4+</span>
                            </div>
                        </label>
                    </div>
                </fieldset>

                <fieldset>
                    <legend class="text-sm font-bold text-slate-900">
                        2. Jenis Layanan Mutasi
                    </legend>
                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-1">
                        <label
                            for="calc_pindah_domisili"
                            :class="mutationType === 'pindah_domisili' ? 'border-selaras-navy bg-white ring-2 ring-selaras-navy' : 'border-slate-300 bg-white hover:border-slate-400'"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                        >
                            <input
                                id="calc_pindah_domisili"
                                type="radio"
                                name="mutation_type"
                                value="pindah_domisili"
                                x-model="mutationType"
                                class="mt-1 h-4 w-4 border-slate-300 text-selaras-navy focus:ring-2 focus:ring-selaras-navy"
                            />
                            <div>
                                <span class="block text-sm font-semibold text-slate-900">Mutasi Pindah Domisili</span>
                                <span class="block text-xs text-slate-600">Pemilik tetap sama, pindah alamat lintas provinsi</span>
                            </div>
                        </label>

                        <label
                            for="calc_balik_nama"
                            :class="mutationType === 'balik_nama' ? 'border-selaras-navy bg-white ring-2 ring-selaras-navy' : 'border-slate-300 bg-white hover:border-slate-400'"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                        >
                            <input
                                id="calc_balik_nama"
                                type="radio"
                                name="mutation_type"
                                value="balik_nama"
                                x-model="mutationType"
                                class="mt-1 h-4 w-4 border-slate-300 text-selaras-navy focus:ring-2 focus:ring-selaras-navy"
                            />
                            <div>
                                <span class="block text-sm font-semibold text-slate-900">Mutasi + Balik Nama</span>
                                <span class="block text-xs text-slate-600">Sekaligus ganti kepemilikan kendaraan bekas</span>
                            </div>
                        </label>
                    </div>
                </fieldset>

                {{-- Info syarat tambahan otomatis muncul jika memilih Mutasi + Balik Nama --}}
                <div
                    x-cloak
                    x-show="mutationType === 'balik_nama'"
                    class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900"
                >
                    <p class="font-bold text-amber-900">Syarat Tambahan Wajib:</p>
                    <p class="mt-1 text-xs leading-relaxed text-amber-800">
                        Pengajuan <strong>Mutasi + Balik Nama</strong> wajib melampirkan unggahan
                        <strong>Kuitansi Jual Beli Bermeterai</strong> saat mengisi formulir mutasi.
                    </p>
                </div>
            </div>

            {{-- Panel Rincian Alokasi Single-Billing PNBP Real-Time --}}
            <div class="space-y-5 lg:col-span-7">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-4">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">
                                Rincian Single-Billing PNBP Tetap
                            </h3>
                            <p class="text-xs text-slate-600">
                                Kategori: <span class="font-semibold text-slate-900" x-text="current.label">Roda 2 / Roda 3</span>
                                • Layanan:
                                <span class="font-semibold text-slate-900" x-text="mutationType === 'balik_nama' ? 'Mutasi + Balik Nama' : 'Mutasi Pindah Domisili'">
                                    Mutasi Pindah Domisili
                                </span>
                            </p>
                        </div>
                        <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                            Tarif Resmi PP 76/2020
                        </span>
                    </div>

                    <dl class="mt-5 space-y-4 text-sm">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <dt class="font-semibold text-slate-900">Alokasi Kas Samsat Asal</dt>
                                    <dd class="text-xs text-slate-600">Penerbitan Surat Mutasi Keluar</dd>
                                </div>
                                <dd class="text-base font-bold text-slate-900" x-text="formatRupiah(current.asal)">
                                    Rp150.000
                                </dd>
                            </div>
                        </div>

                        <div class="space-y-2.5 rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-2.5">
                                <div>
                                    <dt class="font-semibold text-slate-900">Alokasi Kas Samsat Tujuan</dt>
                                    <dd class="text-xs text-slate-600">Penerbitan dokumen &amp; pelat baru</dd>
                                </div>
                                <dd class="text-base font-bold text-slate-900" x-text="formatRupiah(current.tujuan)">
                                    Rp385.000
                                </dd>
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-700">
                                <span>Penerbitan STNK Baru</span>
                                <span class="font-semibold" x-text="formatRupiah(current.stnk)">Rp100.000</span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-700">
                                <span>Penerbitan TNKB (Pelat Nomor / Pasang)</span>
                                <span class="font-semibold" x-text="formatRupiah(current.tnkb)">Rp60.000</span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-700">
                                <span>Penerbitan BPKB Baru / Ganti Kepemilikan</span>
                                <span class="font-semibold" x-text="formatRupiah(current.bpkb)">Rp225.000</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                            <div>
                                <dt class="font-semibold text-emerald-900">BBNKB Kendaraan Bekas (Penyerahan II)</dt>
                                <dd class="text-xs text-emerald-800">Dibebaskan sesuai UU No. 1 Tahun 2022 (UU HKPD)</dd>
                            </div>
                            <dd class="text-base font-bold text-emerald-700" x-text="formatRupiah(current.bbnkb_ii)">
                                Rp0
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-5 flex flex-wrap items-center justify-between gap-4 rounded-xl bg-selaras-navy p-5 text-white">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-slate-200">
                                Total PNBP Tetap — Single-Billing
                            </p>
                            <p class="mt-0.5 text-xs text-slate-200">
                                1 kode Virtual Account terpadu untuk Asal &amp; Tujuan
                            </p>
                        </div>
                        <p class="text-2xl font-bold tracking-tight text-white sm:text-3xl" x-text="formatRupiah(current.total)">
                            Rp535.000
                        </p>
                    </div>
                </div>

                {{-- Tabel Referensi Cepat Kedua Kategori --}}
                <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                        <thead class="bg-slate-50 text-slate-700">
                            <tr>
                                <th scope="col" class="px-4 py-2.5 font-semibold">Kategori</th>
                                <th scope="col" class="px-4 py-2.5 text-right font-semibold">Kas Asal</th>
                                <th scope="col" class="px-4 py-2.5 text-right font-semibold">Kas Tujuan</th>
                                <th scope="col" class="px-4 py-2.5 text-right font-semibold">BBNKB II</th>
                                <th scope="col" class="px-4 py-2.5 text-right font-semibold">Total Tetap</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-slate-800">
                            <tr>
                                <td class="px-4 py-2.5 font-medium">Roda 2 / Roda 3</td>
                                <td class="px-4 py-2.5 text-right">Rp150.000</td>
                                <td class="px-4 py-2.5 text-right">Rp385.000</td>
                                <td class="px-4 py-2.5 text-right font-semibold text-emerald-700">Rp0</td>
                                <td class="px-4 py-2.5 text-right font-bold text-slate-900">Rp535.000</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-2.5 font-medium">Roda 4 atau Lebih</td>
                                <td class="px-4 py-2.5 text-right">Rp250.000</td>
                                <td class="px-4 py-2.5 text-right">Rp675.000</td>
                                <td class="px-4 py-2.5 text-right font-semibold text-emerald-700">Rp0</td>
                                <td class="px-4 py-2.5 text-right font-bold text-slate-900">Rp925.000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Disclaimer Biaya Variabel Daerah (FR-02.3) --}}
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-xs leading-relaxed text-amber-900">
                    <p class="font-bold text-amber-900">
                        Catatan Transparansi Biaya Variabel Daerah (Di Luar PNBP Tetap)
                    </p>
                    <p class="mt-1 text-amber-800">
                        Nominal di atas hanya mencakup PNBP tetap registrasi &amp; identifikasi kendaraan bermotor.
                        Biaya variabel daerah meliputi <strong>PKB (Pajak Kendaraan Bermotor)</strong>,
                        <strong>opsen PKB daerah tujuan</strong>, <strong>SWDKLLJ (Jasa Raharja)</strong>,
                        serta <strong>denda keterlambatan</strong> (bila ada) ditetapkan terpisah oleh Bapenda/Samsat tujuan sesuai NJKB kendaraan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
