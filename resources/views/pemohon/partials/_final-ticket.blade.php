@if ($mutationRequest->status === \App\Enums\MutationStatus::COMPLETED->value)
    <section class="overflow-hidden rounded-xl border border-[#B8DDD0] bg-white shadow-xs">
        <div class="border-b-4 border-[#0F766E] bg-[#142B4F] px-6 py-4 text-white">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-200">Dokumen &amp; Pelat Baru Siap Diambil</p>
                    <h2 class="text-lg font-extrabold text-white">Tiket Final Pengambilan Dokumen &amp; Pelat Nomor Baru</h2>
                </div>
                <span class="inline-flex items-center rounded-full border border-[#B8DDD0] bg-[#ECF6F2] px-3 py-1 text-xs font-bold text-[#0F5132]">
                    SIAP DIAMBIL
                </span>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="rounded-xl border border-[#B8DDD0] bg-[#ECF6F2] p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#0F5132]">Pelat Nomor Baru (TNKB)</p>
                    <p class="mt-1 font-mono text-2xl font-extrabold tracking-wide text-[#142B4F]">
                        {{ $mutationRequest->vehicle->new_plate_number ?? '-' }}
                    </p>
                    <p class="mt-1 text-xs text-[#0F5132]">
                        Menggantikan pelat lama: <span class="font-mono font-bold">{{ $mutationRequest->vehicle->plate_number }}</span>
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-[#F7F9FB] p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#142B4F]">Jadwal &amp; Lokasi Pengambilan</p>
                    <p class="mt-1 text-sm font-bold text-[#142B4F]">
                        {{ $mutationRequest->pickup_schedule ?? '-' }}
                    </p>
                    <p class="mt-1 text-xs text-slate-700">
                        Lokasi: <strong class="text-[#142B4F]">{{ $mutationRequest->destOffice->name }}</strong>
                        @if ($mutationRequest->destOffice->address)
                            — {{ $mutationRequest->destOffice->address }}
                        @endif
                    </p>
                </div>
            </div>

            {{-- Blok Peringatan Wajib Kontras Tinggi dengan border-l-4 (FR-07.2) --}}
            <div role="alert" class="mt-4 rounded-xl border border-[#E6D3A3] border-l-4 border-l-[#92400E] bg-[#FAF4E6] p-4 text-sm text-[#142B4F]">
                <p class="font-extrabold text-[#92400E]">Syarat Mutlak Penyerahan Dokumen Fisik Lama</p>
                <p class="mt-1 font-medium leading-relaxed text-[#142B4F]">
                    Wajib membawa &amp; menyerahkan STNK, BPKB, dan TNKB (pelat nomor) fisik lama untuk penarikan/pemusnahan saat mengambil dokumen baru di Samsat Tujuan.
                </p>
            </div>
        </div>
    </section>
@endif
