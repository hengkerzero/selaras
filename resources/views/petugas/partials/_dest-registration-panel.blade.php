@can('issueVa', $mutationRequest)
    <section class="rounded-xl border border-blue-200 bg-white p-6 shadow-sm">
        <div class="border-b border-slate-200 pb-4">
            <h2 class="text-lg font-bold text-slate-900">Registrasi Samsat Tujuan &amp; Penerbitan VA Single-Billing</h2>
            <p class="mt-1 text-sm text-slate-600">
                Periksa keabsahan e-Fiskal dan Surat Jalan Sementara, lalu terbitkan 1 kode Virtual Account terpadu untuk PNBP Asal &amp; Tujuan.
            </p>
        </div>

        <div class="mt-4 space-y-4">
            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-500">Nomor e-Fiskal</p>
                        <p class="mt-0.5 font-mono font-bold text-slate-900">{{ $mutationRequest->fiscal_number ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-500">Masa Berlaku Surat Jalan</p>
                        <p class="mt-0.5 font-semibold text-slate-900">
                            {{ $mutationRequest->temp_permit_expires_at?->format('d M Y') ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap gap-2">
                    <a
                        href="{{ route('documents.pdf', [$mutationRequest->tracking_code, 'efiskal']) }}"
                        class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-800 transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                    >
                        Unduh e-Fiskal (PDF)
                    </a>
                    <a
                        href="{{ route('documents.pdf', [$mutationRequest->tracking_code, 'surat_jalan']) }}"
                        class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-800 transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                    >
                        Unduh Surat Jalan (PDF)
                    </a>
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 p-4 text-sm">
                <p class="font-bold text-slate-900">Rincian Alokasi PNBP Single-Billing</p>
                <dl class="mt-3 space-y-1.5 text-xs text-slate-700">
                    <div class="flex justify-between">
                        <dt>Kas Samsat Asal ({{ $mutationRequest->originOffice->office_code }})</dt>
                        <dd class="font-semibold text-slate-900">{{ \App\Support\SelarasFormatter::rupiah($pnbpBreakdown['origin_fee']) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Kas Samsat Tujuan — STNK Baru</dt>
                        <dd class="font-semibold text-slate-900">{{ \App\Support\SelarasFormatter::rupiah($pnbpBreakdown['dest_stnk']) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Kas Samsat Tujuan — TNKB (Pelat Nomor)</dt>
                        <dd class="font-semibold text-slate-900">{{ \App\Support\SelarasFormatter::rupiah($pnbpBreakdown['dest_tnkb']) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Kas Samsat Tujuan — BPKB Baru</dt>
                        <dd class="font-semibold text-slate-900">{{ \App\Support\SelarasFormatter::rupiah($pnbpBreakdown['dest_bpkb']) }}</dd>
                    </div>
                    <div class="flex justify-between text-emerald-700">
                        <dt>BBNKB Penyerahan II (UU HKPD)</dt>
                        <dd class="font-bold">{{ \App\Support\SelarasFormatter::rupiah($pnbpBreakdown['bbnkb_ii']) }}</dd>
                    </div>
                    <div class="flex justify-between border-t border-slate-200 pt-2 text-sm font-bold text-slate-900">
                        <dt>Total Tagihan VA Single-Billing</dt>
                        <dd>{{ \App\Support\SelarasFormatter::rupiah($mutationRequest->pnbp_total) }}</dd>
                    </div>
                </dl>
            </div>

            <form
                method="POST"
                action="{{ route('petugas.mutations.va', $mutationRequest->tracking_code) }}"
                class="flex justify-end border-t border-slate-100 pt-4"
            >
                @csrf
                <button
                    type="submit"
                    class="inline-flex items-center rounded-lg bg-selaras-navy px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-selaras-navy-light focus:outline-none focus:ring-2 focus:ring-selaras-navy focus:ring-offset-2"
                >
                    Terbitkan VA Single-Billing
                </button>
            </form>
        </div>
    </section>
@endcan
