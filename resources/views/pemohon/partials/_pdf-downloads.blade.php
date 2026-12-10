@can('downloadPdf', $mutationRequest)
    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
        <div class="flex flex-col gap-3 border-b border-slate-200 pb-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-extrabold text-[#142B4F]">Dokumen Resmi Digital (PDF + QR Code)</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Unduh Surat Jalan Sementara dan e-Fiskal resmi yang terhubung langsung ke halaman verifikasi publik QR.
                </p>
            </div>
            <a
                href="{{ route('public.verify', $mutationRequest->tracking_code) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-[#F7F9FB] px-4 py-2 text-xs font-semibold text-[#142B4F] transition hover:border-[#0F766E] hover:text-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
            >
                Buka Halaman Verifikasi QR
            </a>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-[#F7F9FB] p-5">
                <div>
                    <h3 class="text-sm font-bold text-[#142B4F]">Surat Jalan Sementara (PDF)</h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                        Berlaku sementara selama proses registrasi di Samsat Tujuan.
                    </p>
                    <p class="mt-2.5 text-xs text-slate-700">
                        Berlaku hingga:
                        <strong class="text-[#0F5132]">
                            {{ $mutationRequest->temp_permit_expires_at?->format('d M Y') ?? '-' }}
                        </strong>
                    </p>
                </div>
                <a
                    href="{{ route('documents.pdf', [$mutationRequest->tracking_code, 'surat_jalan']) }}"
                    class="inline-flex items-center justify-center rounded-lg bg-[#0F766E] px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                >
                    Unduh Surat Jalan Sementara (PDF)
                </a>
            </div>

            <div class="flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-[#F7F9FB] p-5">
                <div>
                    <h3 class="text-sm font-bold text-[#142B4F]">e-Fiskal Digital (PDF)</h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                        Dokumen pengesahan cabut berkas antar daerah dari Samsat Asal.
                    </p>
                    <p class="mt-2.5 text-xs text-slate-700">
                        Nomor e-Fiskal:
                        <span class="font-mono font-bold text-[#0F766E]">{{ $mutationRequest->fiscal_number ?? '-' }}</span>
                    </p>
                </div>
                <a
                    href="{{ route('documents.pdf', [$mutationRequest->tracking_code, 'efiskal']) }}"
                    class="inline-flex items-center justify-center rounded-lg bg-[#0F766E] px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                >
                    Unduh e-Fiskal Digital (PDF)
                </a>
            </div>
        </div>
    </section>
@endcan
