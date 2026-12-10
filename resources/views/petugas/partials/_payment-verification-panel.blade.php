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
        class="rounded-xl border border-emerald-200 bg-white p-6 shadow-sm"
    >
        <div class="border-b border-slate-200 pb-4">
            <h2 class="text-lg font-bold text-slate-900">Verifikasi Pembayaran &amp; Finalisasi Pelat Nomor Baru</h2>
            <p class="mt-1 text-sm text-slate-600">
                Periksa bukti pembayaran VA Single-Billing pemohon, lalu tetapkan pelat nomor baru TNKB serta jadwal pengambilan dokumen.
            </p>
        </div>

        <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-semibold uppercase text-slate-500">Nomor Virtual Account</p>
                    <p class="mt-0.5 font-mono font-bold text-slate-900">{{ $mutationRequest->virtual_account_no ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase text-slate-500">Nominal PNBP Tetap</p>
                    <p class="mt-0.5 font-bold text-slate-900">{{ \App\Support\SelarasFormatter::rupiah($mutationRequest->pnbp_total) }}</p>
                </div>
            </div>

            @if ($buktiBayarDoc)
                <div class="mt-3">
                    <a
                        href="{{ route('documents.show', $buktiBayarDoc->id) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-800 transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-selaras-navy"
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
                <label for="new_plate_number" class="block text-sm font-semibold text-slate-800">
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
                    class="mt-1 block w-full rounded-lg border-slate-300 font-mono text-sm uppercase text-slate-900 shadow-sm focus:border-emerald-700 focus:ring-2 focus:ring-emerald-700"
                />
                <p class="mt-1 text-xs" :class="newPlate.trim() === '' ? 'text-slate-600' : (isPlateFormatValid ? 'text-emerald-700 font-medium' : 'text-amber-800 font-medium')">
                    Contoh valid: <span class="font-mono font-semibold">AB 4821 XY</span> (1–2 huruf wilayah, spasi, 1–4 angka, spasi, 1–3 huruf seri).
                </p>
                <x-input-error :messages="$errors->get('new_plate_number')" class="mt-1" />
            </div>

            <div>
                <label for="pickup_schedule" class="block text-sm font-semibold text-slate-800">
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
                    class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-emerald-700 focus:ring-2 focus:ring-emerald-700"
                />
                <x-input-error :messages="$errors->get('pickup_schedule')" class="mt-1" />
            </div>

            <div class="flex justify-end border-t border-slate-100 pt-4">
                <button
                    type="submit"
                    class="inline-flex items-center rounded-lg bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2"
                >
                    Validasi &amp; Selesaikan Mutasi
                </button>
            </div>
        </form>
    </section>
@endcan
