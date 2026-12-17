@can('complete', $mutationRequest)
    @php
        $buktiBayarDoc = $mutationRequest->documents->where('doc_type', 'bukti_bayar')->sortByDesc('id')->first();
    @endphp
    <section
        x-data="{
            newPlate: @js(old('new_plate_number', '')),
            get isPlateFormatValid() {
                return /^[A-Z]{1,2}\s[0-9]{1,4}\s[A-Z]{1,3}$/.test(this.newPlate.trim());
            },
        }"
        class="rounded-xl border border-[#B8DDD0] bg-white p-6 shadow-xs"
    >
        <div class="border-b border-slate-200 pb-4">
            <h2 class="text-lg font-extrabold text-[#142B4F]">Verifikasi Pembayaran &amp; Finalisasi Pelat Nomor Baru</h2>
            <p class="mt-1 text-sm text-slate-600">
                Periksa bukti pembayaran VA (Virtual Account) pemohon, lalu tetapkan pelat nomor baru TNKB serta jadwal pengambilan dokumen.
            </p>
        </div>

        <div class="mt-5 rounded-xl border border-slate-200 bg-[#F7F9FB] p-4 text-sm">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Nomor Virtual Account</p>
                    <p class="mt-0.5 font-mono font-bold text-[#142B4F]">{{ $mutationRequest->virtual_account_no ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Nominal PNBP Tetap</p>
                    <p class="mt-0.5 font-mono font-extrabold text-[#0F766E]">{{ \App\Support\SelarasFormatter::rupiah($mutationRequest->pnbp_total) }}</p>
                </div>
            </div>

            @if ($buktiBayarDoc)
                <div class="mt-3">
                    <a
                        href="{{ route('documents.show', $buktiBayarDoc->id) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-[#142B4F] transition hover:border-[#0F766E] hover:text-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        Pratinjau Bukti Pembayaran
                    </a>
                </div>
            @endif
        </div>

        <form
            method="POST"
            action="{{ route('petugas.mutations.complete', $mutationRequest->tracking_code) }}"
            class="mt-5 space-y-4"
        >
            @csrf

            <div>
                <label for="new_plate_number" class="block text-sm font-semibold text-[#142B4F]">
                    Pelat Nomor Baru (Format TNKB Indonesia)
                </label>
                <input
                    id="new_plate_number"
                    name="new_plate_number"
                    type="text"
                    x-model="newPlate"
                    @input="newPlate = newPlate.toUpperCase()"
                    value="{{ old('new_plate_number') }}"
                    placeholder="AB 4821 XY"
                    pattern="[A-Z]{1,2}\s[0-9]{1,4}\s[A-Z]{1,3}"
                    required
                    class="mt-1.5 block w-full rounded-lg border-slate-200 bg-white font-mono text-sm uppercase text-[#142B4F] shadow-xs focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                />
                <p class="mt-1 text-xs" :class="newPlate.trim() === '' ? 'text-slate-600' : (isPlateFormatValid ? 'text-[#0F5132] font-semibold' : 'text-[#92400E] font-semibold')">
                    Contoh valid: <span class="font-mono font-bold">AB 4821 XY</span> (1–2 huruf wilayah, spasi, 1–4 angka, spasi, 1–3 huruf seri).
                </p>
                <x-input-error :messages="$errors->get('new_plate_number')" class="mt-1" />
            </div>

            <div>
                <label for="pickup_schedule" class="block text-sm font-semibold text-[#142B4F]">
                    Jadwal Pengambilan STNK, BPKB &amp; TNKB Baru
                </label>
                <input
                    id="pickup_schedule"
                    name="pickup_schedule"
                    type="text"
                    maxlength="180"
                    value="{{ old('pickup_schedule') }}"
                    placeholder="Senin–Jumat, 08.00–14.00 WIB di Loket Mutasi Samsat Tujuan"
                    required
                    class="mt-1.5 block w-full rounded-lg border-slate-200 bg-white text-sm text-[#142B4F] shadow-xs focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                />
                <x-input-error :messages="$errors->get('pickup_schedule')" class="mt-1" />
            </div>

            <div class="flex justify-end border-t border-slate-200 pt-4">
                <button
                    type="submit"
                    class="inline-flex items-center rounded-lg bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                >
                    Validasi &amp; Selesaikan Mutasi
                </button>
            </div>
        </form>
    </section>
@endcan
