@can('issueVa', $mutationRequest)
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
        <div class="border-b border-slate-200 pb-4">
            <h2 class="text-lg font-extrabold text-[#142B4F]">Registrasi Samsat Tujuan &amp; Penerbitan VA Pembayaran Terpadu</h2>
            <p class="mt-1 text-sm text-slate-600">
                Periksa keabsahan e-Fiskal dan Surat Jalan Sementara, lalu terbitkan 1 kode Virtual Account (VA) terpadu untuk PNBP Asal &amp; Tujuan.
            </p>
        </div>

        <div class="mt-5 space-y-4">
            <div class="rounded-xl border border-slate-200 bg-[#F7F9FB] p-4 text-sm">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Nomor e-Fiskal</p>
                        <p class="mt-0.5 font-mono font-bold text-[#0F766E]">{{ $mutationRequest->fiscal_number ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Masa Berlaku Surat Jalan</p>
                        <p class="mt-0.5 font-bold text-[#0F5132]">
                            {{ $mutationRequest->temp_permit_expires_at?->format('d M Y') ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap gap-2">
                    <a
                        href="{{ route('documents.pdf', [$mutationRequest->tracking_code, 'efiskal']) }}"
                        class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-[#142B4F] transition hover:border-[#0F766E] hover:text-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        Unduh e-Fiskal (PDF)
                    </a>
                    <a
                        href="{{ route('documents.pdf', [$mutationRequest->tracking_code, 'surat_jalan']) }}"
                        class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-[#142B4F] transition hover:border-[#0F766E] hover:text-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        Unduh Surat Jalan (PDF)
                    </a>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 p-4 text-sm">
                <p class="font-bold text-[#142B4F]">Rincian Alokasi PNBP Pembayaran Terpadu</p>
                <dl class="mt-3 space-y-2 text-xs text-slate-700">
                    <div class="flex justify-between">
                        <dt>Kas Samsat Asal ({{ $mutationRequest->originOffice->office_code }})</dt>
                        <dd class="font-mono font-bold text-[#142B4F]">{{ \App\Support\SelarasFormatter::rupiah($pnbpBreakdown['origin_fee']) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Kas Samsat Tujuan — STNK Baru</dt>
                        <dd class="font-mono font-bold text-[#142B4F]">{{ \App\Support\SelarasFormatter::rupiah($pnbpBreakdown['dest_stnk']) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Kas Samsat Tujuan — TNKB (Pelat Nomor)</dt>
                        <dd class="font-mono font-bold text-[#142B4F]">{{ \App\Support\SelarasFormatter::rupiah($pnbpBreakdown['dest_tnkb']) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Kas Samsat Tujuan — BPKB Baru</dt>
                        <dd class="font-mono font-bold text-[#142B4F]">{{ \App\Support\SelarasFormatter::rupiah($pnbpBreakdown['dest_bpkb']) }}</dd>
                    </div>
                    <div class="flex justify-between text-[#0F5132]">
                        <dt class="font-semibold">BBNKB II / Bea Balik Nama (UU HKPD)</dt>
                        <dd class="font-mono font-bold">{{ \App\Support\SelarasFormatter::rupiah($pnbpBreakdown['bbnkb_ii']) }}</dd>
                    </div>
                    <div class="flex justify-between border-t border-slate-200 pt-2.5 text-sm font-extrabold text-[#142B4F]">
                        <dt>Total Tagihan VA Terpadu</dt>
                        <dd class="font-mono text-[#0F766E]">{{ \App\Support\SelarasFormatter::rupiah($mutationRequest->pnbp_total) }}</dd>
                    </div>
                </dl>
            </div>

            <form
                method="POST"
                action="{{ route('petugas.mutations.va', $mutationRequest->tracking_code) }}"
                class="flex justify-end border-t border-slate-200 pt-4"
            >
                @csrf
                <button
                    type="submit"
                    class="inline-flex items-center rounded-lg bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                >
                    Terbitkan VA Pembayaran
                </button>
            </form>
        </div>
    </section>
@endcan
