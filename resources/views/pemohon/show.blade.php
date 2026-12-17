@php
    use App\Enums\MutationStatus;
    use App\Support\SelarasFormatter;

    $typeLabel = $mutationRequest->mutation_type === 'balik_nama' ? 'Mutasi + Balik Nama' : 'Pindah Domisili';
    $slaOverdue = SelarasFormatter::isSlaOverdue($mutationRequest->sla_deadline);
    $docLabels = [
        'ktp' => 'KTP Pemilik / Pemohon',
        'stnk' => 'STNK Asli',
        'bpkb' => 'BPKB',
        'kuitansi' => 'Kuitansi Jual Beli',
        'cek_fisik' => 'Foto Gesek Cek Fisik',
        'bukti_bayar' => 'Bukti Pembayaran PNBP',
    ];
@endphp

<x-selaras-layout :title="'Detail Pengajuan ' . $mutationRequest->tracking_code">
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
                    Detail progres mutasi dan riwayat layanan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <x-status-badge
                    :status="$mutationRequest->status"
                    :sla-deadline="$mutationRequest->sla_deadline"
                    :show-sla="false"
                    size="md"
                />
                <a
                    href="{{ route('pemohon.dashboard') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-[#142B4F] shadow-xs transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                >
                    &larr; Kembali ke Pengajuan Saya
                </a>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-6xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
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
                    @if ($stepOffice['office']?->address)
                        <p class="mt-1 text-xs text-slate-600">{{ $stepOffice['office']->address }}</p>
                    @endif
                </div>
            @endforeach
        </section>

        {{-- Blok Batas Waktu & Info Status Kontekstual --}}
        <section aria-label="Informasi status dan batas waktu layanan" class="space-y-3">
            @if ($mutationRequest->sla_deadline !== null)
                <div class="flex flex-col gap-3 rounded-xl border border-l-4 p-4 sm:flex-row sm:items-center sm:justify-between {{ $slaOverdue ? 'border-[#F3C6C6] border-l-[#991B1B] bg-[#FDF2F2] text-[#991B1B]' : 'border-[#CBD5E1] border-l-[#1E3A5F] bg-[#EEF3F8] text-[#1E3A5F]' }}">
                    <div class="space-y-0.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-sm font-bold">
                                {{ $slaOverdue ? 'Batas Waktu Layanan Terlewati' : 'Estimasi Batas Waktu Layanan' }}
                            </p>
                            @if ($slaOverdue)
                                <span class="inline-flex items-center rounded-full border border-[#F3C6C6] bg-white px-2.5 py-0.5 text-xs font-bold text-[#991B1B]">
                                    Melewati Batas Waktu
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-700">
                            Batas waktu: {{ $mutationRequest->sla_deadline->format('d M Y H:i') }} WIB
                        </p>
                    </div>
                    <p class="font-mono text-sm font-bold {{ $slaOverdue ? 'text-[#991B1B]' : 'text-[#142B4F]' }}">
                        {{ SelarasFormatter::slaRemaining($mutationRequest->sla_deadline) }}
                    </p>
                </div>
            @endif

            @if ($mutationRequest->status === MutationStatus::AWAITING_HELPER_CHECK->value)
                <div role="status" class="rounded-xl border border-[#CBD5E1] border-l-4 border-l-[#1E3A5F] bg-[#EEF3F8] p-4 text-sm text-[#142B4F]">
                    <p class="font-bold text-[#1E3A5F]">
                        Batas Kedatangan Cek Fisik Pemohon: 7 hari sejak persetujuan berkas
                    </p>
                    <p class="mt-1 leading-relaxed text-slate-700">
                        Silakan bawa kendaraan Anda ke <strong class="text-[#142B4F]">{{ $mutationRequest->helperOffice?->name }}</strong>
                        @if ($mutationRequest->helperOffice?->address)
                            ({{ $mutationRequest->helperOffice->address }})
                        @endif
                        untuk gesek nomor rangka dan mesin. Hitung batas waktu petugas dijeda hingga cek fisik dilakukan.
                    </p>
                </div>
            @elseif ($mutationRequest->status === MutationStatus::REVISION_NEEDED->value)
                <div role="status" class="rounded-xl border border-[#E6D3A3] border-l-4 border-l-[#92400E] bg-[#FAF4E6] p-4 text-sm text-[#142B4F]">
                    <p class="font-bold text-[#92400E]">Perlu Revisi Berkas Persyaratan</p>
                    <p class="mt-1 leading-relaxed text-slate-700">
                        Batas waktu petugas dijeda sementara. Unggah ulang hanya pada berkas yang ditolak di bagian bawah; berkas yang sudah disetujui tetap terkunci aman.
                    </p>
                </div>
            @elseif ($mutationRequest->status === MutationStatus::AWAITING_PAYMENT->value)
                <div role="status" class="rounded-xl border border-[#E6D3A3] border-l-4 border-l-[#92400E] bg-[#FAF4E6] p-4 text-sm text-[#142B4F]">
                    <p class="font-bold text-[#92400E]">Menunggu Pembayaran Terpadu PNBP</p>
                    <p class="mt-1 leading-relaxed text-slate-700">
                        Batas waktu petugas dijeda hingga Anda menyelesaikan pembayaran tagihan Virtual Account dan mengunggah bukti bayar.
                    </p>
                </div>
            @elseif ($mutationRequest->status === MutationStatus::COMPLETED->value)
                <div role="status" class="rounded-xl border border-[#B8DDD0] border-l-4 border-l-[#0F5132] bg-[#ECF6F2] p-4 text-sm text-[#142B4F]">
                    <p class="font-bold text-[#0F5132]">Proses Mutasi Selesai</p>
                    <p class="mt-1 leading-relaxed text-slate-700">
                        Pelat nomor baru telah ditetapkan. Perhatikan jadwal pengambilan serta syarat penyerahan dokumen fisik lama di Samsat Tujuan.
                    </p>
                </div>
            @elseif ($mutationRequest->status === MutationStatus::REJECTED->value)
                <div role="alert" class="rounded-xl border border-[#F3C6C6] border-l-4 border-l-[#991B1B] bg-[#FDF2F2] p-4 text-sm text-[#142B4F]">
                    <p class="font-bold text-[#991B1B]">Pengajuan Ditolak Permanen</p>
                    <p class="mt-1 leading-relaxed text-slate-700">
                        {{ $mutationRequest->rejection_reason ?: 'Pengajuan tidak memenuhi ketentuan verifikasi Samsat.' }}
                    </p>
                </div>
            @endif
        </section>

        {{-- Slot Ekstensi Modular (PDF, VA Single-Billing, & Tiket Final) --}}
        @includeIf('pemohon.partials._pdf-downloads', ['mutationRequest' => $mutationRequest])
        @includeIf('pemohon.partials._payment-va', ['mutationRequest' => $mutationRequest, 'pnbpBreakdown' => $pnbpBreakdown])
        @includeIf('pemohon.partials._final-ticket', ['mutationRequest' => $mutationRequest])

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- Kolom Kiri (2/3): Berkas Persyaratan & Revisi Parsial + Data Kendaraan --}}
            <div class="space-y-6 lg:col-span-2">
                {{-- Berkas Persyaratan & Revisi Parsial --}}
                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                    <div class="border-b border-slate-200 pb-4">
                        <h2 class="text-lg font-extrabold text-[#142B4F]">Berkas Persyaratan</h2>
                        <p class="mt-1 text-sm text-slate-600">
                            Pratinjau dokumen privat Anda. Jika ada berkas ditolak, unggah ulang khusus pada kartu berkas terkait.
                        </p>
                    </div>

                    <div class="mt-5 space-y-4">
                        @forelse ($mutationRequest->documents as $doc)
                            @php
                                $docTitle = $docLabels[$doc->doc_type] ?? strtoupper($doc->doc_type);
                                $canReviseThis = $mutationRequest->status === MutationStatus::REVISION_NEEDED->value
                                    && $doc->status === 'rejected';
                            @endphp
                            <article class="rounded-xl border p-4 {{ $doc->status === 'rejected' ? 'border-[#F3C6C6] bg-[#FDF2F2]' : ($doc->status === 'approved' ? 'border-[#B8DDD0] bg-[#ECF6F2]/50' : 'border-slate-200 bg-white') }}">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="space-y-1.5">
                                        <h3 class="text-sm font-bold text-[#142B4F]">{{ $docTitle }}</h3>
                                        <div class="flex flex-wrap items-center gap-2">
                                            @if ($doc->status === 'approved')
                                                <span class="inline-flex items-center gap-1 rounded-full border border-[#B8DDD0] bg-[#ECF6F2] px-2.5 py-0.5 text-xs font-semibold text-[#0F5132]">
                                                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span>Disetujui &amp; Terkunci</span>
                                                </span>
                                            @elseif ($doc->status === 'rejected')
                                                <span class="inline-flex items-center rounded-full border border-[#F3C6C6] bg-[#FDF2F2] px-2.5 py-0.5 text-xs font-semibold text-[#991B1B]">
                                                    Ditolak — Perlu Revisi
                                                </span>
                                            @else
                                                <span class="inline-flex items-center rounded-full border border-[#CBD5E1] bg-[#EEF3F8] px-2.5 py-0.5 text-xs font-semibold text-[#1E3A5F]">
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
                                        Lihat Berkas
                                    </a>
                                </div>

                                @if ($doc->status === 'rejected' && $doc->review_notes)
                                    <div class="mt-3 rounded-lg border border-[#F3C6C6] bg-white px-3.5 py-2 text-xs text-[#991B1B]">
                                        <span class="font-bold">Catatan Petugas:</span> {{ $doc->review_notes }}
                                    </div>
                                @endif

                                @if ($canReviseThis)
                                    <form
                                        method="POST"
                                        action="{{ route('pemohon.mutations.revise', [$mutationRequest->tracking_code, $doc->id]) }}"
                                        enctype="multipart/form-data"
                                        x-data="{
                                            fileError: '',
                                            fileInfo: '',
                                            submitting: false,
                                            checkFile(event) {
                                                const input = event.target;
                                                const file = input.files && input.files[0] ? input.files[0] : null;
                                                this.fileError = '';
                                                this.fileInfo = '';
                                                if (!file) return;

                                                const ext = (file.name.split('.').pop() || '').toLowerCase();
                                                if (!['jpg', 'jpeg', 'png', 'pdf'].includes(ext)) {
                                                    this.fileError = 'Format file harus JPG, JPEG, PNG, atau PDF.';
                                                    input.value = '';
                                                    window.dispatchEvent(new CustomEvent('selaras-toast', { detail: { type: 'warning', message: this.fileError } }));
                                                    return;
                                                }
                                                if (file.size > 2 * 1024 * 1024) {
                                                    this.fileError = 'Ukuran file maksimal 2 MB.';
                                                    input.value = '';
                                                    window.dispatchEvent(new CustomEvent('selaras-toast', { detail: { type: 'warning', message: this.fileError } }));
                                                    return;
                                                }
                                                this.fileInfo = file.name + ' (' + Math.max(1, Math.round(file.size / 1024)) + ' KB)';
                                            },
                                        }"
                                        @submit="submitting = true"
                                        class="mt-4 space-y-3 border-t border-[#F3C6C6] pt-3.5"
                                    >
                                        @csrf
                                        <div>
                                            <label for="revise_file_{{ $doc->id }}" class="block text-xs font-bold text-[#142B4F]">
                                                Unggah Ulang {{ $docTitle }} (JPG/JPEG/PNG/PDF, maks. 2 MB)
                                            </label>
                                            <input
                                                id="revise_file_{{ $doc->id }}"
                                                name="file"
                                                type="file"
                                                accept=".jpg,.jpeg,.png,.pdf"
                                                required
                                                @change="checkFile($event)"
                                                class="mt-1.5 block w-full text-xs text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-[#142B4F] file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                                            />
                                            <p x-show="fileInfo" x-cloak class="mt-1 text-xs font-semibold text-[#0F5132]" x-text="fileInfo"></p>
                                            <p x-show="fileError" x-cloak role="alert" class="mt-1 text-xs font-semibold text-[#991B1B]" x-text="fileError"></p>
                                            <x-input-error :messages="$errors->get('file')" class="mt-1" />
                                        </div>

                                        <button
                                            type="submit"
                                            :disabled="submitting"
                                            class="inline-flex items-center rounded-lg bg-[#0F766E] px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#115E59] disabled:cursor-not-allowed disabled:opacity-60 focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                                        >
                                            <span x-text="submitting ? 'Mengunggah...' : 'Unggah Ulang Berkas'">Unggah Ulang Berkas</span>
                                        </button>
                                    </form>
                                @endif
                            </article>
                        @empty
                            <p class="text-sm text-slate-600">Belum ada berkas yang tercatat.</p>
                        @endforelse
                    </div>
                </section>

                {{-- Ringkasan Kendaraan & Rincian PNBP --}}
                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                    <h2 class="border-b border-slate-200 pb-3 text-lg font-extrabold text-[#142B4F]">Data Kendaraan &amp; PNBP Tetap</h2>

                    <div class="mt-4 grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <dl class="space-y-2.5 text-sm">
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">Nomor Polisi Asal</dt>
                                <dd class="font-mono font-bold text-[#142B4F]">{{ $mutationRequest->vehicle->plate_number }}</dd>
                            </div>
                            @if ($mutationRequest->vehicle->new_plate_number)
                                <div class="flex justify-between gap-2">
                                    <dt class="text-slate-600">Pelat Nomor Baru</dt>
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
                                <dt class="text-slate-600">Pemilik Terdaftar</dt>
                                <dd class="text-right font-semibold text-[#142B4F]">{{ $mutationRequest->vehicle->registered_owner_name }}</dd>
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
                                <dt class="text-slate-600">Kas Samsat Asal</dt>
                                <dd class="font-mono font-bold text-[#142B4F]">{{ SelarasFormatter::rupiah($pnbpBreakdown['origin_fee']) }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">Kas Samsat Tujuan</dt>
                                <dd class="font-mono font-bold text-[#142B4F]">{{ SelarasFormatter::rupiah($pnbpBreakdown['dest_total']) }}</dd>
                            </div>
                            <div class="flex justify-between gap-2 text-[#0F5132]">
                                <dt class="font-semibold">BBNKB II / Bea Balik Nama (UU HKPD)</dt>
                                <dd class="font-mono font-bold">{{ SelarasFormatter::rupiah($pnbpBreakdown['bbnkb_ii']) }}</dd>
                            </div>
                            <div class="flex justify-between gap-2 border-t border-slate-200 pt-2.5 text-base font-extrabold text-[#142B4F]">
                                <dt>Total PNBP Tetap</dt>
                                <dd class="font-mono text-[#0F766E]">{{ SelarasFormatter::rupiah($mutationRequest->pnbp_total) }}</dd>
                            </div>
                        </dl>
                    </div>
                </section>
            </div>

            {{-- Kolom Kanan (1/3): Timeline Progres Mutasi --}}
            <aside class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                <h2 class="border-b border-slate-200 pb-3 text-lg font-extrabold text-[#142B4F]">Timeline Progres</h2>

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
                        <li class="text-sm text-slate-600">Belum ada riwayat log progres.</li>
                    @endforelse
                </ol>
            </aside>
        </div>
    </div>
</x-selaras-layout>
