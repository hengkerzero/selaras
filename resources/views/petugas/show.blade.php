@php
    use App\Enums\MutationStatus;
    use App\Support\SelarasFormatter;

    $user = auth()->user();
    $typeLabel = $mutationRequest->mutation_type === 'balik_nama' ? 'Mutasi + Balik Nama' : 'Pindah Domisili';
    $docLabels = [
        'ktp' => 'KTP Pemilik / Pemohon',
        'stnk' => 'STNK Asli',
        'bpkb' => 'BPKB',
        'kuitansi' => 'Kuitansi Jual Beli',
        'cek_fisik' => 'Foto Gesek Cek Fisik',
        'bukti_bayar' => 'Bukti Pembayaran PNBP',
    ];
    $canReview = $user->can('reviewDocuments', $mutationRequest);
    $canReject = $user->can('reject', $mutationRequest);
@endphp

<x-selaras-layout :title="'Workspace Petugas — ' . $mutationRequest->tracking_code">
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="font-mono text-2xl font-bold tracking-tight text-slate-900">
                        {{ $mutationRequest->tracking_code }}
                    </h1>
                    <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                        {{ $typeLabel }}
                    </span>
                </div>
                <p class="text-sm text-slate-600">
                    Workspace eksekusi dan verifikasi berkas antar kantor Samsat.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <x-status-badge
                    :status="$mutationRequest->status"
                    :sla-deadline="$mutationRequest->sla_deadline"
                    :show-sla="$mutationRequest->sla_deadline !== null"
                    size="md"
                />

                @if ($canReject)
                    <button
                        type="button"
                        x-data
                        @click="$dispatch('open-modal', 'confirm-reject-mutation')"
                        class="inline-flex items-center rounded-lg border border-red-700 bg-red-700 px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2"
                    >
                        Tolak Permanen
                    </button>
                @endif

                <a
                    href="{{ route('petugas.dashboard') }}"
                    class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                >
                    Kembali ke Antrean
                </a>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        {{-- Rute 3 Kantor Samsat --}}
        <section aria-label="Rute kantor Samsat" class="grid grid-cols-1 gap-4 md:grid-cols-3">
            @foreach ([
                ['role' => 'Samsat Asal', 'office' => $mutationRequest->originOffice],
                ['role' => 'Samsat Bantuan (Cek Fisik)', 'office' => $mutationRequest->helperOffice],
                ['role' => 'Samsat Tujuan', 'office' => $mutationRequest->destOffice],
            ] as $stepOffice)
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $stepOffice['role'] }}</p>
                    <p class="mt-1 text-sm font-bold text-slate-900">
                        [{{ $stepOffice['office']?->office_code ?? '-' }}] {{ $stepOffice['office']?->name ?? '-' }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-600">
                        {{ $stepOffice['office']?->city ?? '-' }}, {{ $stepOffice['office']?->province ?? '-' }}
                    </p>
                </div>
            @endforeach
        </section>

        @if ($mutationRequest->status === MutationStatus::REJECTED->value)
            <div role="alert" class="rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-900">
                <p class="font-bold">Pengajuan Ditolak Permanen</p>
                <p class="mt-1 text-red-800">{{ $mutationRequest->rejection_reason }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- Kolom Kiri (2/3): Panel Aksi Kontekstual + Data Kendaraan & Pemohon --}}
            <div class="space-y-6 lg:col-span-2">
                {{-- Panel Review Berkas Awal (pending_doc_check oleh Samsat Asal) --}}
                @if ($canReview)
                    <section class="rounded-xl border border-blue-200 bg-white p-6 shadow-sm">
                        <div class="border-b border-slate-200 pb-4">
                            <h2 class="text-lg font-bold text-slate-900">Workspace Review Berkas Awal</h2>
                            <p class="mt-1 text-sm text-slate-600">
                                Periksa setiap dokumen persyaratan. Jika ada yang ditolak, wajib isi catatan agar pemohon dapat melakukan revisi parsial.
                            </p>
                        </div>

                        <form
                            method="POST"
                            action="{{ route('petugas.mutations.review', $mutationRequest->tracking_code) }}"
                            class="mt-5 space-y-4"
                        >
                            @csrf

                            @foreach ($mutationRequest->documents as $doc)
                                @php
                                    $docTitle = $docLabels[$doc->doc_type] ?? strtoupper($doc->doc_type);
                                    $initialDecision = old("decisions.{$doc->id}", $doc->status === 'rejected' ? 'rejected' : 'approved');
                                @endphp
                                <div
                                    x-data="{ decision: @js($initialDecision) }"
                                    class="rounded-xl border border-slate-200 p-4"
                                >
                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                        <div>
                                            <h3 class="text-sm font-bold text-slate-900">{{ $docTitle }}</h3>
                                            <div class="mt-1 flex flex-wrap items-center gap-2">
                                                @if ($doc->status === 'approved')
                                                    <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">
                                                        Sebelumnya Disetujui
                                                    </span>
                                                @elseif ($doc->status === 'rejected')
                                                    <span class="inline-flex rounded-full border border-red-200 bg-red-50 px-2 py-0.5 text-[11px] font-semibold text-red-700">
                                                        Sebelumnya Ditolak
                                                    </span>
                                                @else
                                                    <span class="inline-flex rounded-full border border-blue-200 bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-blue-700">
                                                        Menunggu Verifikasi
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <a
                                            href="{{ route('documents.show', $doc->id) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-800 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                                        >
                                            Pratinjau Berkas
                                        </a>
                                    </div>

                                    <div class="mt-4 flex flex-wrap gap-4">
                                        <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-emerald-800">
                                            <input
                                                type="radio"
                                                name="decisions[{{ $doc->id }}]"
                                                value="approved"
                                                x-model="decision"
                                                class="h-4 w-4 border-slate-300 text-emerald-700 focus:ring-2 focus:ring-emerald-700"
                                            />
                                            <span>Setujui</span>
                                        </label>

                                        <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-red-700">
                                            <input
                                                type="radio"
                                                name="decisions[{{ $doc->id }}]"
                                                value="rejected"
                                                x-model="decision"
                                                class="h-4 w-4 border-slate-300 text-red-700 focus:ring-2 focus:ring-red-700"
                                            />
                                            <span>Tolak / Minta Revisi</span>
                                        </label>
                                    </div>

                                    <div x-show="decision === 'rejected'" x-cloak class="mt-3">
                                        <label for="note_{{ $doc->id }}" class="block text-xs font-semibold text-slate-800">
                                            Catatan Penolakan (Wajib)
                                        </label>
                                        <textarea
                                            id="note_{{ $doc->id }}"
                                            name="notes[{{ $doc->id }}]"
                                            rows="2"
                                            :required="decision === 'rejected'"
                                            placeholder="Contoh: Foto BPKB buram, silakan unggah ulang lebih jelas."
                                            class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-red-700 focus:ring-2 focus:ring-red-700"
                                        >{{ old("notes.{$doc->id}", $doc->review_notes) }}</textarea>
                                        <x-input-error :messages="$errors->get('notes.' . $doc->id)" class="mt-1" />
                                    </div>
                                </div>
                            @endforeach

                            <x-input-error :messages="$errors->get('decisions')" />

                            <div class="flex justify-end border-t border-slate-100 pt-4">
                                <button
                                    type="submit"
                                    class="inline-flex items-center rounded-lg bg-selaras-navy px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-selaras-navy-light focus:outline-none focus:ring-2 focus:ring-selaras-navy focus:ring-offset-2"
                                >
                                    Simpan Hasil Review Berkas
                                </button>
                            </div>
                        </form>
                    </section>
                @endif

                {{-- Hook Panel Eksekusi Lanjutan untuk Issue #19 --}}
                @includeIf('petugas.partials._physical-check-panel', ['mutationRequest' => $mutationRequest])
                @includeIf('petugas.partials._origin-clearance-panel', ['mutationRequest' => $mutationRequest])
                @includeIf('petugas.partials._dest-registration-panel', ['mutationRequest' => $mutationRequest, 'pnbpBreakdown' => $pnbpBreakdown])
                @includeIf('petugas.partials._payment-verification-panel', ['mutationRequest' => $mutationRequest])

                @if ($user->can('downloadPdf', $mutationRequest) && $mutationRequest->status !== MutationStatus::DEST_REGISTRATION->value)
                    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">Dokumen Resmi Digital</h2>
                                <p class="mt-0.5 text-xs text-slate-600">
                                    No. e-Fiskal: <span class="font-mono font-semibold text-slate-800">{{ $mutationRequest->fiscal_number ?? '-' }}</span>
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <a
                                    href="{{ route('documents.pdf', [$mutationRequest->tracking_code, 'efiskal']) }}"
                                    class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-800 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                                >
                                    Unduh e-Fiskal (PDF)
                                </a>
                                <a
                                    href="{{ route('documents.pdf', [$mutationRequest->tracking_code, 'surat_jalan']) }}"
                                    class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-800 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                                >
                                    Unduh Surat Jalan (PDF)
                                </a>
                            </div>
                        </div>
                    </section>
                @endif

                {{-- Daftar Dokumen Read-Only saat Bukan Tahap Review Berkas --}}
                @if (! $canReview)
                    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="border-b border-slate-200 pb-3 text-lg font-bold text-slate-900">Dokumen Terlampir</h2>
                        <div class="mt-4 space-y-3">
                            @forelse ($mutationRequest->documents as $doc)
                                <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-slate-200 p-3">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">
                                            {{ $docLabels[$doc->doc_type] ?? strtoupper($doc->doc_type) }}
                                        </p>
                                        <p class="text-xs text-slate-600">Status: {{ strtoupper($doc->status) }}</p>
                                    </div>
                                    <a
                                        href="{{ route('documents.show', $doc->id) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-800 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                                    >
                                        Pratinjau Berkas
                                    </a>
                                </div>
                            @empty
                                <p class="text-sm text-slate-600">Belum ada berkas terlampir.</p>
                            @endforelse
                        </div>
                    </section>
                @endif

                {{-- Ringkasan Kendaraan, Pemohon & PNBP --}}
                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="border-b border-slate-200 pb-3 text-lg font-bold text-slate-900">Identitas Kendaraan &amp; Pemohon</h2>

                    <div class="mt-4 grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <dl class="space-y-2 text-sm">
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">Nomor Polisi</dt>
                                <dd class="font-mono font-semibold text-slate-900">{{ $mutationRequest->vehicle->plate_number }}</dd>
                            </div>
                            @if ($mutationRequest->vehicle->new_plate_number)
                                <div class="flex justify-between gap-2">
                                    <dt class="text-slate-600">Pelat Baru</dt>
                                    <dd class="font-mono font-bold text-emerald-700">{{ $mutationRequest->vehicle->new_plate_number }}</dd>
                                </div>
                            @endif
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">Merek / Tipe</dt>
                                <dd class="text-right font-medium text-slate-900">
                                    {{ $mutationRequest->vehicle->brand_model }} ({{ $mutationRequest->vehicle->manufacture_year }})
                                </dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">Warna</dt>
                                <dd class="font-medium text-slate-900">{{ $mutationRequest->vehicle->color }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">No. Rangka</dt>
                                <dd class="font-mono text-xs text-slate-900">{{ $mutationRequest->vehicle->chassis_no }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">No. Mesin</dt>
                                <dd class="font-mono text-xs text-slate-900">{{ $mutationRequest->vehicle->engine_no }}</dd>
                            </div>
                        </dl>

                        <dl class="space-y-2 rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm">
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">Pemohon</dt>
                                <dd class="text-right font-semibold text-slate-900">{{ $mutationRequest->user->name }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">No. Telepon</dt>
                                <dd class="font-medium text-slate-900">{{ $mutationRequest->user->phone ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">Email</dt>
                                <dd class="text-right font-medium text-slate-900">{{ $mutationRequest->user->email }}</dd>
                            </div>
                            <div class="flex justify-between gap-2 border-t border-slate-200 pt-2 font-bold text-slate-900">
                                <dt>Total PNBP Tetap</dt>
                                <dd>{{ SelarasFormatter::rupiah($mutationRequest->pnbp_total) }}</dd>
                            </div>
                        </dl>
                    </div>
                </section>
            </div>

            {{-- Kolom Kanan (1/3): Timeline Log Mutasi --}}
            <aside class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="border-b border-slate-200 pb-3 text-lg font-bold text-slate-900">Riwayat Log Audit</h2>

                <ol class="mt-5 space-y-5 border-l-2 border-slate-200 pl-4">
                    @forelse ($mutationRequest->logs as $log)
                        <li class="relative">
                            <span
                                class="absolute -left-[23px] top-1 h-3 w-3 rounded-full border-2 border-white {{ $log->is_sla_overdue ? 'bg-red-600' : 'bg-selaras-navy' }}"
                                aria-hidden="true"
                            ></span>
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-bold text-slate-900">{{ $log->title }}</p>
                                @if ($log->is_sla_overdue)
                                    <span class="inline-flex rounded-full bg-red-100 px-2 py-0.5 text-[11px] font-semibold text-red-700">
                                        SLA Overdue
                                    </span>
                                @endif
                            </div>
                            <p class="mt-1 text-xs leading-relaxed text-slate-700">{{ $log->description }}</p>
                            <p class="mt-1.5 text-[11px] font-medium text-slate-500">
                                {{ $log->created_at?->format('d M Y H:i') }} WIB • {{ $log->actor?->name ?? 'Sistem' }}
                            </p>
                        </li>
                    @empty
                        <li class="text-sm text-slate-500">Belum ada log aktivitas.</li>
                    @endforelse
                </ol>
            </aside>
        </div>
    </div>

    {{-- Modal Konfirmasi Tolak Permanen --}}
    @if ($canReject)
        <x-modal name="confirm-reject-mutation" :show="$errors->has('rejection_reason')" focusable>
            <form method="POST" action="{{ route('petugas.mutations.reject', $mutationRequest->tracking_code) }}" class="p-6">
                @csrf
                <h2 class="text-lg font-bold text-slate-900">Konfirmasi Penolakan Permanen</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Tindakan ini menghentikan proses mutasi <strong>{{ $mutationRequest->tracking_code }}</strong> secara permanen dan tidak dapat dibatalkan.
                </p>

                <div class="mt-4">
                    <label for="rejection_reason" class="block text-sm font-semibold text-slate-800">
                        Alasan Penolakan Permanen (Min. 5 karakter)
                    </label>
                    <textarea
                        id="rejection_reason"
                        name="rejection_reason"
                        rows="3"
                        required
                        minlength="5"
                        placeholder="Tuliskan alasan penolakan resmi untuk dicatat di log audit..."
                        class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-red-700 focus:ring-2 focus:ring-red-700"
                    >{{ old('rejection_reason') }}</textarea>
                    <x-input-error :messages="$errors->get('rejection_reason')" class="mt-1.5" />
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button
                        type="button"
                        @click="$dispatch('close')"
                        class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="inline-flex items-center rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2"
                    >
                        Konfirmasi Tolak Permanen
                    </button>
                </div>
            </form>
        </x-modal>
    @endif
</x-selaras-layout>
