@can('issueEfiskal', $mutationRequest)
    @php
        $cekFisikDoc = $mutationRequest->documents->firstWhere('doc_type', 'cek_fisik');
    @endphp
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
        <div class="border-b border-slate-200 pb-4">
            <h2 class="text-lg font-extrabold text-[#142B4F]">Pengesahan Cabut Berkas &amp; Penerbitan e-Fiskal</h2>
            <p class="mt-1 text-sm text-slate-600">
                Verifikasi bukti cek fisik bantuan bersegel digital sebelum menerbitkan e-Fiskal dan Surat Jalan Sementara (30 hari).
            </p>
        </div>

        <div class="mt-5 space-y-4">
            <div class="rounded-xl border border-[#B8DDD0] bg-[#ECF6F2] p-4 text-sm text-[#0F5132]">
                <p class="font-bold">Hasil Cek Fisik Bantuan Terverifikasi</p>
                <p class="mt-1 text-xs text-slate-700">
                    Waktu Cek Fisik: {{ $mutationRequest->physical_checked_at?->format('d M Y H:i') ?? '-' }} WIB
                </p>
                <p class="mt-2 text-xs font-bold text-[#142B4F]">Kode Integritas Cek Fisik:</p>
                <p class="mt-1 break-all rounded-lg border border-[#B8DDD0] bg-white px-3 py-2 font-mono text-xs text-[#142B4F]">
                    {{ $mutationRequest->physical_check_hash ?? '-' }}
                </p>

                @if ($cekFisikDoc)
                    <div class="mt-3">
                        <a
                            href="{{ route('documents.show', $cekFisikDoc->id) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center rounded-lg border border-[#B8DDD0] bg-white px-3.5 py-2 text-xs font-semibold text-[#0F5132] transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                        >
                            Pratinjau Foto Gesek Cek Fisik
                        </a>
                    </div>
                @endif
            </div>

            <form
                method="POST"
                action="{{ route('petugas.mutations.efiskal', $mutationRequest->tracking_code) }}"
                class="flex justify-end border-t border-slate-200 pt-4"
            >
                @csrf
                <button
                    type="submit"
                    class="inline-flex items-center rounded-lg bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                >
                    Sahkan Cabut Berkas &amp; Terbitkan e-Fiskal
                </button>
            </form>
        </div>
    </section>
@endcan
