@if ($mutationRequest->status === \App\Enums\MutationStatus::COMPLETED->value)
    <section class="rounded-xl border-2 border-emerald-300 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-2 border-b border-slate-200 pb-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Dokumen &amp; Pelat Baru Siap Diambil</p>
                <h2 class="text-lg font-bold text-slate-900">Tiket Final Pengambilan Dokumen &amp; Pelat Nomor Baru</h2>
            </div>
            <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                SIAP DIAMBIL
            </span>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                <p class="text-xs font-semibold uppercase text-emerald-800">Pelat Nomor Baru (TNKB)</p>
                <p class="mt-1 font-mono text-2xl font-bold tracking-wide text-emerald-900">
                    {{ $mutationRequest->vehicle->new_plate_number ?? '-' }}
                </p>
                <p class="mt-1 text-xs text-emerald-800">
                    Menggantikan pelat lama: <span class="font-mono font-semibold">{{ $mutationRequest->vehicle->plate_number }}</span>
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase text-slate-600">Jadwal &amp; Lokasi Pengambilan</p>
                <p class="mt-1 text-sm font-bold text-slate-900">
                    {{ $mutationRequest->pickup_schedule ?? '-' }}
                </p>
                <p class="mt-1 text-xs text-slate-700">
                    Lokasi: <strong>{{ $mutationRequest->destOffice->name }}</strong>
                    @if ($mutationRequest->destOffice->address)
                        — {{ $mutationRequest->destOffice->address }}
                    @endif
                </p>
            </div>
        </div>

        <div role="alert" class="mt-4 rounded-xl border-2 border-amber-500 bg-amber-50 p-4 text-sm text-amber-950">
            <p class="font-bold text-amber-950">Syarat Mutlak Penyerahan Dokumen Fisik Lama</p>
            <p class="mt-1 font-medium leading-relaxed text-amber-900">
                Wajib membawa &amp; menyerahkan STNK, BPKB, dan TNKB (pelat nomor) fisik lama untuk penarikan/pemusnahan saat mengambil dokumen baru di Samsat Tujuan.
            </p>
        </div>
    </section>
@endif
