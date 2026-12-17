{{-- Kalkulator Transparansi PNBP Interaktif (Alpine.js < 100 ms tanpa reload) --}}
<section id="kalkulator-pnbp" class="border-t border-slate-200 bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="inline-flex items-center rounded-md border border-[#CBD5E1] bg-[#EEF3F8] px-3 py-1 text-xs font-bold text-[#1E3A5F]">
                PP No. 76 Tahun 2020 &amp; UU No. 1 Tahun 2022 (UU HKPD)
            </span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-[#142B4F] sm:text-3xl">
                Kalkulator Transparansi PNBP (Penerimaan Negara Bukan Pajak)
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
            <div class="space-y-6 rounded-xl border border-slate-200 bg-[#F7F9FB] p-6 lg:col-span-5">
                <fieldset>
                    <legend class="text-sm font-bold text-[#142B4F]">
                        1. Kategori Kendaraan
                    </legend>
                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-1">
                        <label
                            for="calc_roda_2_3"
                            :class="category === 'roda_2_3' ? 'border-[#0F766E] bg-white ring-1 ring-[#0F766E]' : 'border-slate-200 bg-white hover:border-slate-300'"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                        >
                            <input
                                id="calc_roda_2_3"
                                type="radio"
                                name="vehicle_category"
                                value="roda_2_3"
                                x-model="category"
                                class="mt-1 h-4 w-4 border-slate-300 text-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                            />
                            <div>
                                <span class="block text-sm font-semibold text-[#142B4F]">Roda 2 / Roda 3</span>
                                <span class="block text-xs text-slate-600">Sepeda motor, skuter, atau kendaraan roda tiga</span>
                            </div>
                        </label>

                        <label
                            for="calc_roda_4_plus"
                            :class="category === 'roda_4_plus' ? 'border-[#0F766E] bg-white ring-1 ring-[#0F766E]' : 'border-slate-200 bg-white hover:border-slate-300'"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                        >
                            <input
                                id="calc_roda_4_plus"
                                type="radio"
                                name="vehicle_category"
                                value="roda_4_plus"
                                x-model="category"
                                class="mt-1 h-4 w-4 border-slate-300 text-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                            />
                            <div>
                                <span class="block text-sm font-semibold text-[#142B4F]">Roda 4 atau Lebih</span>
                                <span class="block text-xs text-slate-600">Mobil penumpang, niaga, atau kendaraan roda 4+</span>
                            </div>
                        </label>
                    </div>
                </fieldset>

                <fieldset>
                    <legend class="text-sm font-bold text-[#142B4F]">
                        2. Jenis Layanan Mutasi
                    </legend>
                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-1">
                        <label
                            for="calc_pindah_domisili"
                            :class="mutationType === 'pindah_domisili' ? 'border-[#0F766E] bg-white ring-1 ring-[#0F766E]' : 'border-slate-200 bg-white hover:border-slate-300'"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                        >
                            <input
                                id="calc_pindah_domisili"
                                type="radio"
                                name="mutation_type"
                                value="pindah_domisili"
                                x-model="mutationType"
                                class="mt-1 h-4 w-4 border-slate-300 text-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                            />
                            <div>
                                <span class="block text-sm font-semibold text-[#142B4F]">Mutasi Pindah Domisili</span>
                                <span class="block text-xs text-slate-600">Pemilik tetap sama, pindah alamat lintas provinsi</span>
                            </div>
                        </label>

                        <label
                            for="calc_balik_nama"
                            :class="mutationType === 'balik_nama' ? 'border-[#0F766E] bg-white ring-1 ring-[#0F766E]' : 'border-slate-200 bg-white hover:border-slate-300'"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                        >
                            <input
                                id="calc_balik_nama"
                                type="radio"
                                name="mutation_type"
                                value="balik_nama"
                                x-model="mutationType"
                                class="mt-1 h-4 w-4 border-slate-300 text-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                            />
                            <div>
                                <span class="block text-sm font-semibold text-[#142B4F]">Mutasi + Balik Nama</span>
                                <span class="block text-xs text-slate-600">Sekaligus ganti kepemilikan kendaraan bekas</span>
                            </div>
                        </label>
                    </div>
                </fieldset>

                {{-- Info syarat tambahan otomatis muncul jika memilih Mutasi + Balik Nama --}}
                <div
                    x-cloak
                    x-show="mutationType === 'balik_nama'"
                    class="rounded-xl border border-[#E6D3A3] border-l-4 border-l-[#92400E] bg-[#FAF4E6] p-4 text-sm text-[#142B4F]"
                >
                    <p class="font-bold text-[#92400E]">Syarat Tambahan Wajib:</p>
                    <p class="mt-1 text-xs leading-relaxed text-[#142B4F]">
                        Pengajuan <strong>Mutasi + Balik Nama</strong> wajib melampirkan unggahan
                        <strong>Kuitansi Jual Beli Bermeterai</strong> saat mengisi formulir mutasi.
                    </p>
                </div>
            </div>

            {{-- Panel Rincian Alokasi Tagihan Terpadu PNBP Terkini --}}
            <div class="space-y-5 lg:col-span-7">
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-4">
                        <div>
                            <h3 class="text-lg font-bold text-[#142B4F]">
                                Rincian Tagihan Terpadu PNBP Tetap
                            </h3>
                            <p class="text-xs text-slate-600">
                                Kategori: <span class="font-semibold text-[#142B4F]" x-text="current.label">Roda 2 / Roda 3</span>
                                • Layanan:
                                <span class="font-semibold text-[#142B4F]" x-text="mutationType === 'balik_nama' ? 'Mutasi + Balik Nama' : 'Mutasi Pindah Domisili'">
                                    Mutasi Pindah Domisili
                                </span>
                            </p>
                        </div>
                        <span class="rounded-full border border-[#B8DDD0] bg-[#ECF6F2] px-3 py-1 text-xs font-semibold text-[#0F5132]">
                            Tarif Resmi PP 76/2020
                        </span>
                    </div>

                    <dl class="mt-5 space-y-4 text-sm">
                        <div class="rounded-xl border border-slate-200 bg-[#F7F9FB] p-4">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <dt class="font-semibold text-[#142B4F]">Alokasi Kas Samsat Asal</dt>
                                    <dd class="text-xs text-slate-600">Penerbitan Surat Mutasi Keluar</dd>
                                </div>
                                <dd class="font-mono text-base font-bold text-[#142B4F]" x-text="formatRupiah(current.asal)">
                                    Rp150.000
                                </dd>
                            </div>
                        </div>

                        <div class="space-y-2.5 rounded-xl border border-slate-200 bg-[#F7F9FB] p-4">
                            <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-2.5">
                                <div>
                                    <dt class="font-semibold text-[#142B4F]">Alokasi Kas Samsat Tujuan</dt>
                                    <dd class="text-xs text-slate-600">Penerbitan dokumen &amp; pelat baru</dd>
                                </div>
                                <dd class="font-mono text-base font-bold text-[#142B4F]" x-text="formatRupiah(current.tujuan)">
                                    Rp385.000
                                </dd>
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-700">
                                <span>Penerbitan STNK Baru</span>
                                <span class="font-mono font-semibold" x-text="formatRupiah(current.stnk)">Rp100.000</span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-700">
                                <span>Penerbitan TNKB (Pelat Nomor / Pasang)</span>
                                <span class="font-mono font-semibold" x-text="formatRupiah(current.tnkb)">Rp60.000</span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-700">
                                <span>Penerbitan BPKB Baru / Ganti Kepemilikan</span>
                                <span class="font-mono font-semibold" x-text="formatRupiah(current.bpkb)">Rp225.000</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-4 rounded-xl border border-[#B8DDD0] bg-[#ECF6F2] p-4">
                            <div>
                                <dt class="font-semibold text-[#0F5132]">BBNKB II / Bea Balik Nama (Penyerahan II)</dt>
                                <dd class="text-xs text-[#0F5132]">Dibebaskan sesuai UU No. 1 Tahun 2022 (UU HKPD)</dd>
                            </div>
                            <dd class="font-mono text-base font-bold text-[#0F5132]" x-text="formatRupiah(current.bbnkb_ii)">
                                Rp0
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-5 flex flex-wrap items-center justify-between gap-4 rounded-xl border-b-4 border-[#0F766E] bg-[#142B4F] p-5 text-white">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-slate-200">
                                Total PNBP Tetap — Tagihan Terpadu
                            </p>
                            <p class="mt-0.5 text-xs text-slate-200">
                                1 kode VA (Virtual Account) terpadu untuk Asal &amp; Tujuan
                            </p>
                        </div>
                        <p class="font-mono text-2xl font-bold tracking-tight text-white sm:text-3xl" x-text="formatRupiah(current.total)">
                            Rp535.000
                        </p>
                    </div>
                </div>

                {{-- Tabel Referensi Cepat Kedua Kategori --}}
                <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                        <thead class="bg-[#F7F9FB] text-[#142B4F]">
                            <tr>
                                <th scope="col" class="px-4 py-2.5 font-semibold">Kategori</th>
                                <th scope="col" class="px-4 py-2.5 text-right font-semibold">Kas Asal</th>
                                <th scope="col" class="px-4 py-2.5 text-right font-semibold">Kas Tujuan</th>
                                <th scope="col" class="px-4 py-2.5 text-right font-semibold">BBNKB II</th>
                                <th scope="col" class="px-4 py-2.5 text-right font-semibold">Total Tetap</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-slate-700">
                            <tr>
                                <td class="px-4 py-2.5 font-medium text-[#142B4F]">Roda 2 / Roda 3</td>
                                <td class="px-4 py-2.5 text-right font-mono">Rp150.000</td>
                                <td class="px-4 py-2.5 text-right font-mono">Rp385.000</td>
                                <td class="px-4 py-2.5 text-right font-mono font-semibold text-[#0F5132]">Rp0</td>
                                <td class="px-4 py-2.5 text-right font-mono font-bold text-[#142B4F]">Rp535.000</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-2.5 font-medium text-[#142B4F]">Roda 4 atau Lebih</td>
                                <td class="px-4 py-2.5 text-right font-mono">Rp250.000</td>
                                <td class="px-4 py-2.5 text-right font-mono">Rp675.000</td>
                                <td class="px-4 py-2.5 text-right font-mono font-semibold text-[#0F5132]">Rp0</td>
                                <td class="px-4 py-2.5 text-right font-mono font-bold text-[#142B4F]">Rp925.000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Disclaimer Biaya Variabel Daerah (FR-02.3) --}}
                <div class="rounded-xl border border-[#E6D3A3] border-l-4 border-l-[#92400E] bg-[#FAF4E6] p-4 text-xs leading-relaxed text-[#142B4F]">
                    <p class="font-bold text-[#92400E]">
                        Catatan Biaya Daerah (Di Luar PNBP Tetap)
                    </p>
                    <p class="mt-1 text-[#142B4F]">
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
