@can('issueEfiskal', $mutationRequest)
    @php
        $cekFisikDoc = $mutationRequest->documents->firstWhere('doc_type', 'cek_fisik');
    @endphp
    <section class="rounded-xl border border-blue-200 bg-white p-6 shadow-sm">
        <div class="border-b border-slate-200 pb-4">
            <h2 class="text-lg font-bold text-slate-900">Pengesahan Cabut Berkas &amp; Penerbitan e-Fiskal</h2>
            <p class="mt-1 text-sm text-slate-600">
                Verifikasi bukti cek fisik bantuan ber-hash SHA-256 sebelum menerbitkan e-Fiskal dan Surat Jalan Sementara (30 hari).
            </p>
        </div>

        <div class="mt-4 space-y-4">
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
                <p class="font-bold text-emerald-900">Hasil Cek Fisik Bantuan Terverifikasi</p>
                <p class="mt-1 text-xs text-emerald-800">
                    Waktu Cek Fisik: {{ $mutationRequest->physical_checked_at?->format('d M Y H:i') ?? '-' }} WIB
                </p>
                <p class="mt-2 text-xs font-semibold text-emerald-900">Hash Integritas (SHA-256):</p>
                <p class="mt-0.5 break-all font-mono text-xs text-emerald-900">
                    {{ $mutationRequest->physical_check_hash ?? '-' }}
                </p>

                @if ($cekFisikDoc)
                    <div class="mt-3">
                        <a
                            href="{{ route('documents.show', $cekFisikDoc->id) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center rounded-lg border border-emerald-300 bg-white px-3 py-1.5 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100 focus:outline-none focus:ring-2 focus:ring-emerald-700"
                        >
                            Pratinjau Foto Gesek Cek Fisik
                        </a>
                    </div>
                @endif
            </div>

            <form
                method="POST"
                action="{{ route('petugas.mutations.efiskal', $mutationRequest->tracking_code) }}"
                class="flex justify-end border-t border-slate-100 pt-4"
            >
                @csrf
                <button
                    type="submit"
                    class="inline-flex items-center rounded-lg bg-selaras-navy px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-selaras-navy-light focus:outline-none focus:ring-2 focus:ring-selaras-navy focus:ring-offset-2"
                >
                    Sahkan Cabut Berkas &amp; Terbitkan e-Fiskal
                </button>
            </form>
        </div>
    </section>
@endcan
