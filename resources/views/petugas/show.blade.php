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
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="font-mono text-2xl font-extrabold tracking-tight text-[#142B4F] sm:text-3xl">
                        {{ $mutationRequest->tracking_code }}
                    </h1>
                    <span class="inline-flex items-center rounded-full border border-[#CBD5E1] bg-[#EEF3F8] px-3 py-0.5 text-xs font-bold text-[#1E3A5F]">
                        {{ $typeLabel }}
                    </span>
                </div>
                <p class="text-sm text-slate-600">
                    Workspace eksekusi dan verifikasi berkas.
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
                        class="inline-flex items-center rounded-lg border border-[#991B1B] bg-[#991B1B] px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#7F1D1D] focus:outline-none focus:ring-2 focus:ring-[#991B1B] focus:ring-offset-2"
                    >
                        Tolak Permanen
                    </button>
                @endif

                <a
                    href="{{ route('petugas.dashboard') }}"
                    class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-[#142B4F] shadow-xs transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                >
                    &larr; Kembali ke Antrean
                </a>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
        {{-- Rute 3 Kantor Samsat --}}
        <section aria-label="Rute kantor Samsat" class="grid grid-cols-1 gap-4 md:grid-cols-3">
            @foreach ([
                ['step' => '1', 'role' => 'Samsat Asal', 'office' => $mutationRequest->originOffice, 'accent' => 'bg-[#142B4F]'],
                ['step' => '2', 'role' => 'Samsat Bantuan (Cek Fisik)', 'office' => $mutationRequest->helperOffice, 'accent' => 'bg-[#1E3A5F]'],
                ['step' => '3', 'role' => 'Samsat Tujuan', 'office' => $mutationRequest->destOffice, 'accent' => 'bg-[#0F766E]'],
            ] as $stepOffice)
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                    <div class="flex items-center gap-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full {{ $stepOffice['accent'] }} text-[10px] font-bold text-white" aria-hidden="true">
                            {{ $stepOffice['step'] }}
                        </span>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-600">{{ $stepOffice['role'] }}</p>
                    </div>
                    <p class="mt-2 text-sm font-bold text-[#142B4F]">
                        [{{ $stepOffice['office']?->office_code ?? '-' }}] {{ $stepOffice['office']?->name ?? '-' }}
                    </p>
                    <p class="mt-0.5 text-xs font-medium text-slate-600">
                        {{ $stepOffice['office']?->city ?? '-' }}, {{ $stepOffice['office']?->province ?? '-' }}
                    </p>
                </div>
            @endforeach
        </section>

        @if ($mutationRequest->status === MutationStatus::REJECTED->value)
            <div role="alert" class="rounded-xl border border-[#F3C6C6] border-l-4 border-l-[#991B1B] bg-[#FDF2F2] p-4 text-sm text-[#142B4F]">
                <p class="font-bold text-[#991B1B]">Pengajuan Ditolak Permanen</p>
                <p class="mt-1 text-slate-700">{{ $mutationRequest->rejection_reason }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- Kolom Kiri (2/3): Panel Aksi Kontekstual + Data Kendaraan & Pemohon --}}
            <div class="space-y-6 lg:col-span-2">
                {{-- Panel Review Berkas Awal (pending_doc_check oleh Samsat Asal) --}}
                @if ($canReview)
                    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                        <div class="border-b border-slate-200 pb-4">
                            <h2 class="text-lg font-extrabold text-[#142B4F]">Workspace Review Berkas Awal</h2>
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
                                    $isApprovedLocked = $doc->status === 'approved';
                                    $initialDecision = old("decisions.{$doc->id}", $doc->status === 'rejected' ? 'rejected' : 'approved');
                                @endphp
                                <div
                                    @if (! $isApprovedLocked)
                                        x-data="{ decision: @js($initialDecision) }"
                                    @endif
                                    class="rounded-xl border p-4 {{ $isApprovedLocked ? 'border-[#B8DDD0] bg-[#ECF6F2]/40' : 'border-slate-200 bg-[#F7F9FB]' }}"
                                >
                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                        <div>
                                            <h3 class="text-sm font-bold text-[#142B4F]">{{ $docTitle }}</h3>
                                            <div class="mt-1 flex flex-wrap items-center gap-2">
                                                @if ($isApprovedLocked)
                                                    <span class="inline-flex items-center gap-1 rounded-full border border-[#B8DDD0] bg-[#ECF6F2] px-2.5 py-0.5 text-[11px] font-bold text-[#0F5132]">
                                                        Disetujui &amp; Terkunci
                                                    </span>
                                                @elseif ($doc->status === 'rejected')
                                                    <span class="inline-flex rounded-full border border-[#F3C6C6] bg-[#FDF2F2] px-2.5 py-0.5 text-[11px] font-bold text-[#991B1B]">
                                                        Sebelumnya Ditolak
                                                    </span>
                                                @else
                                                    <span class="inline-flex rounded-full border border-[#CBD5E1] bg-[#EEF3F8] px-2.5 py-0.5 text-[11px] font-bold text-[#1E3A5F]">
                                                        Menunggu Verifikasi
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <a
                                            href="{{ route('documents.show', $doc->id) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-[#142B4F] transition hover:border-[#0F766E] hover:text-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                                        >
                                            Pratinjau Berkas
                                        </a>
                                    </div>

                                    @if ($isApprovedLocked)
                                        <input type="hidden" name="decisions[{{ $doc->id }}]" value="approved" />
                                        <p class="mt-3 text-xs text-slate-600">
                                            Dokumen ini sudah disetujui pada review sebelumnya dan terkunci.
                                        </p>
                                    @else
                                        <div class="mt-4 flex flex-wrap gap-4">
                                            <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-[#0F5132]">
                                                <input
                                                    type="radio"
                                                    name="decisions[{{ $doc->id }}]"
                                                    value="approved"
                                                    x-model="decision"
                                                    class="h-4 w-4 border-slate-300 text-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                                                />
                                                <span>Setujui</span>
                                            </label>

                                            <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-[#991B1B]">
                                                <input
                                                    type="radio"
                                                    name="decisions[{{ $doc->id }}]"
                                                    value="rejected"
                                                    x-model="decision"
                                                    class="h-4 w-4 border-slate-300 text-[#991B1B] focus:ring-2 focus:ring-[#991B1B]"
                                                />
                                                <span>Tolak / Minta Revisi</span>
                                            </label>
                                        </div>

                                        <div x-show="decision === 'rejected'" x-cloak class="mt-3">
                                            <label for="note_{{ $doc->id }}" class="block text-xs font-bold text-[#142B4F]">
                                                Catatan Penolakan (Wajib)
                                            </label>
                                            <textarea
                                                id="note_{{ $doc->id }}"
                                                name="notes[{{ $doc->id }}]"
                                                rows="2"
                                                :required="decision === 'rejected'"
                                                placeholder="Contoh: Foto BPKB buram, silakan unggah ulang lebih jelas."
                                                class="mt-1.5 block w-full rounded-lg border-slate-200 bg-white text-sm text-[#142B4F] shadow-xs focus:border-[#991B1B] focus:ring-2 focus:ring-[#991B1B]"
                                            >{{ old("notes.{$doc->id}", $doc->review_notes) }}</textarea>
                                            <x-input-error :messages="$errors->get('notes.' . $doc->id)" class="mt-1" />
                                        </div>
                                    @endif
                                </div>
                            @endforeach

                            <x-input-error :messages="$errors->get('decisions')" />

                            <div class="flex justify-end border-t border-slate-200 pt-4">
                                <button
                                    type="submit"
                                    class="inline-flex items-center rounded-lg bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                                >
                                    Simpan Hasil Review Berkas
                                </button>
                            </div>
                        </form>
                    </section>
                @endif

                {{-- Hook Panel Eksekusi Lanjutan --}}
                @includeIf('petugas.partials._physical-check-panel', ['mutationRequest' => $mutationRequest])
                @includeIf('petugas.partials._origin-clearance-panel', ['mutationRequest' => $mutationRequest])
                @includeIf('petugas.partials._dest-registration-panel', ['mutationRequest' => $mutationRequest, 'pnbpBreakdown' => $pnbpBreakdown])
                @includeIf('petugas.partials._payment-verification-panel', ['mutationRequest' => $mutationRequest])

                @if ($user->can('downloadPdf', $mutationRequest) && $mutationRequest->status !== MutationStatus::DEST_REGISTRATION->value)
                    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-sm font-bold text-[#142B4F]">Dokumen Resmi Digital</h2>
                                <p class="mt-0.5 text-xs text-slate-600">
                                    No. e-Fiskal: <span class="font-mono font-bold text-[#0F766E]">{{ $mutationRequest->fiscal_number ?? '-' }}</span>
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <a
                                    href="{{ route('documents.pdf', [$mutationRequest->tracking_code, 'efiskal']) }}"
                                    class="inline-flex items-center rounded-lg border border-slate-200 bg-[#F7F9FB] px-3.5 py-1.5 text-xs font-semibold text-[#142B4F] transition hover:border-[#0F766E] hover:bg-[#0F766E] hover:text-white focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                                >
                                    Unduh e-Fiskal (PDF)
                                </a>
                                <a
                                    href="{{ route('documents.pdf', [$mutationRequest->tracking_code, 'surat_jalan']) }}"
                                    class="inline-flex items-center rounded-lg border border-slate-200 bg-[#F7F9FB] px-3.5 py-1.5 text-xs font-semibold text-[#142B4F] transition hover:border-[#0F766E] hover:bg-[#0F766E] hover:text-white focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                                >
                                    Unduh Surat Jalan (PDF)
                                </a>
                            </div>
                        </div>
                    </section>
                @endif

                {{-- Daftar Dokumen Read-Only saat Bukan Tahap Review Berkas --}}
                @if (! $canReview)
                    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                        <h2 class="border-b border-slate-200 pb-3 text-lg font-extrabold text-[#142B4F]">Dokumen Terlampir</h2>
                        <div class="mt-4 space-y-3">
                            @forelse ($mutationRequest->documents as $doc)
                                <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-slate-200 bg-[#F7F9FB] p-3.5">
                                    <div>
                                        <p class="text-sm font-bold text-[#142B4F]">
                                            {{ $docLabels[$doc->doc_type] ?? strtoupper($doc->doc_type) }}
                                        </p>
                                        <p class="text-xs text-slate-600">Status: <span class="font-semibold">{{ strtoupper($doc->status) }}</span></p>
                                    </div>
                                    <a
                                        href="{{ route('documents.show', $doc->id) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-[#142B4F] transition hover:border-[#0F766E] hover:text-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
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
                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                    <h2 class="border-b border-slate-200 pb-3 text-lg font-extrabold text-[#142B4F]">Identitas Kendaraan &amp; Pemohon</h2>

                    <div class="mt-4 grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <dl class="space-y-2.5 text-sm">
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">Nomor Polisi</dt>
                                <dd class="font-mono font-bold text-[#142B4F]">{{ $mutationRequest->vehicle->plate_number }}</dd>
                            </div>
                            @if ($mutationRequest->vehicle->new_plate_number)
                                <div class="flex justify-between gap-2">
                                    <dt class="text-slate-600">Pelat Baru</dt>
                                    <dd class="font-mono font-extrabold text-[#0F5132]">{{ $mutationRequest->vehicle->new_plate_number }}</dd>
                                </div>
                            @endif
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">Merek / Tipe</dt>
                                <dd class="text-right font-semibold text-[#142B4F]">
                                    {{ $mutationRequest->vehicle->brand_model }} ({{ $mutationRequest->vehicle->manufacture_year }})
                                </dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">Warna</dt>
                                <dd class="font-medium text-slate-700">{{ $mutationRequest->vehicle->color }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">No. Rangka</dt>
                                <dd class="font-mono text-xs text-slate-700">{{ $mutationRequest->vehicle->chassis_no }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">No. Mesin</dt>
                                <dd class="font-mono text-xs text-slate-700">{{ $mutationRequest->vehicle->engine_no }}</dd>
                            </div>
                        </dl>

                        <dl class="space-y-2 rounded-xl border border-slate-200 bg-[#F7F9FB] p-4 text-sm">
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">Pemohon</dt>
                                <dd class="text-right font-bold text-[#142B4F]">{{ $mutationRequest->user->name }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">No. Telepon</dt>
                                <dd class="font-medium text-slate-700">{{ $mutationRequest->user->phone ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">Email</dt>
                                <dd class="text-right font-medium text-slate-700">{{ $mutationRequest->user->email }}</dd>
                            </div>
                            <div class="flex justify-between gap-2 border-t border-slate-200 pt-2.5 text-base font-extrabold text-[#142B4F]">
                                <dt>Total PNBP Tetap</dt>
                                <dd class="font-mono text-[#0F766E]">{{ SelarasFormatter::rupiah($mutationRequest->pnbp_total) }}</dd>
                            </div>
                        </dl>
                    </div>
                </section>
            </div>

            {{-- Kolom Kanan (1/3): Timeline Log Mutasi --}}
            <aside class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                <h2 class="border-b border-slate-200 pb-3 text-lg font-extrabold text-[#142B4F]">Riwayat Log Audit</h2>

                <ol class="mt-5 space-y-5 border-l-2 border-slate-200 pl-4">
                    @forelse ($mutationRequest->logs as $log)
                        <li class="relative">
                            <span
                                class="absolute -left-[23px] top-1 h-3 w-3 rounded-full border-2 border-white {{ $log->is_sla_overdue ? 'bg-[#991B1B]' : 'bg-[#0F766E]' }}"
                                aria-hidden="true"
                            ></span>
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-bold text-[#142B4F]">{{ $log->title }}</p>
                                @if ($log->is_sla_overdue)
                                    <span class="inline-flex rounded-full border border-[#F3C6C6] bg-[#FDF2F2] px-2 py-0.5 text-[11px] font-bold text-[#991B1B]">
                                        Melewati Batas Waktu
                                    </span>
                                @endif
                            </div>
                            <p class="mt-1 text-xs leading-relaxed text-slate-700">{{ $log->description }}</p>
                            <p class="mt-1.5 text-[11px] font-medium text-slate-600">
                                {{ $log->created_at?->format('d M Y H:i') }} WIB • {{ $log->actor?->name ?? 'Sistem' }}
                            </p>
                        </li>
                    @empty
                        <li class="text-sm text-slate-600">Belum ada log aktivitas.</li>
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
                <h2 class="text-lg font-extrabold text-[#142B4F]">Konfirmasi Penolakan Permanen</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Tindakan ini menghentikan proses mutasi <strong class="text-[#142B4F]">{{ $mutationRequest->tracking_code }}</strong> secara permanen dan tidak dapat dibatalkan.
                </p>

                <div class="mt-4">
                    <label for="rejection_reason" class="block text-sm font-semibold text-[#142B4F]">
                        Alasan Penolakan Permanen (Min. 5 karakter)
                    </label>
                    <textarea
                        id="rejection_reason"
                        name="rejection_reason"
                        rows="3"
                        required
                        minlength="5"
                        placeholder="Tuliskan alasan penolakan resmi untuk dicatat di log audit..."
                        class="mt-1.5 block w-full rounded-lg border-slate-200 bg-white text-sm text-[#142B4F] shadow-xs focus:border-[#991B1B] focus:ring-2 focus:ring-[#991B1B]"
                    >{{ old('rejection_reason') }}</textarea>
                    <x-input-error :messages="$errors->get('rejection_reason')" class="mt-1.5" />
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button
                        type="button"
                        @click="$dispatch('close')"
                        class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-[#142B4F] hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="inline-flex items-center rounded-lg bg-[#991B1B] px-5 py-2 text-sm font-semibold text-white shadow-xs hover:bg-[#7F1D1D] focus:outline-none focus:ring-2 focus:ring-[#991B1B] focus:ring-offset-2"
                    >
                        Konfirmasi Tolak Permanen
                    </button>
                </div>
            </form>
        </x-modal>
    @endif
</x-selaras-layout>
