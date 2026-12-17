<x-selaras-layout title="Verifikasi Publik {{ $mutationRequest->tracking_code }} — SELARAS" :minimal="true">
    <div class="mx-auto max-w-4xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
        {{-- Kartu Utama Verifikasi Publik (tanpa mengekspos berkas privat atau nomor telepon) --}}
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b-4 border-[#0F766E] bg-[#142B4F] px-6 py-5 text-white sm:px-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#99F6E4]">
                            Verifikasi Keabsahan Mutasi Resmi
                        </p>
                        <h1 class="mt-1 font-mono text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                            {{ $mutationRequest->tracking_code }}
                        </h1>
                    </div>
                    <div class="flex shrink-0 flex-col items-start gap-1.5 sm:items-end">
                        <span class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-300">
                            Status Terkini
                        </span>
                        <x-status-badge :status="$mutationRequest->status" size="md" />
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8 space-y-6">
                {{-- Rute Koridor Antar Samsat --}}
                <div class="rounded-lg border border-slate-200 bg-[#F7F9FB] px-4 py-3 text-sm">
                    <span class="text-xs font-semibold text-slate-600">Rute:</span>
                    <span class="ml-1 font-semibold text-[#142B4F]">
                        {{ $mutationRequest->originOffice->name }}
                        <span class="mx-1.5 text-[#0F766E]">&rarr;</span>
                        {{ $mutationRequest->helperOffice->name }}
                        <span class="mx-1.5 text-[#0F766E]">&rarr;</span>
                        {{ $mutationRequest->destOffice->name }}
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div class="space-y-3 rounded-xl border border-slate-200 bg-[#F7F9FB] p-5 text-sm">
                        <h2 class="border-b border-slate-200 pb-2 text-base font-bold text-[#142B4F]">
                            Identitas Kendaraan &amp; Pemilik
                        </h2>
                        <dl class="space-y-2 pt-1">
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
                                <dt class="text-slate-600">Merk / Model</dt>
                                <dd class="text-right font-semibold text-[#142B4F]">{{ $mutationRequest->vehicle->brand_model }} ({{ $mutationRequest->vehicle->manufacture_year }})</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">Warna</dt>
                                <dd class="font-medium text-slate-700">{{ $mutationRequest->vehicle->color }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">Pemilik</dt>
                                <dd class="text-right font-semibold text-[#142B4F]">{{ $mutationRequest->user->name }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-slate-600">NIK Tersamar</dt>
                                <dd class="font-mono font-bold text-[#142B4F]">{{ $maskedNik }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="space-y-3 rounded-xl border border-slate-200 bg-[#F7F9FB] p-5 text-sm">
                        <h2 class="border-b border-slate-200 pb-2 text-base font-bold text-[#142B4F]">
                            Keabsahan e-Fiskal &amp; Cek Fisik
                        </h2>
                        <dl class="space-y-2.5 pt-1">
                            <div>
                                <dt class="text-xs font-medium text-slate-600">Nomor e-Fiskal</dt>
                                <dd class="mt-0.5 font-mono font-bold text-[#0F766E]">{{ $mutationRequest->fiscal_number ?? 'Belum Diterbitkan' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-600">Masa Berlaku Surat Jalan</dt>
                                <dd class="mt-0.5 font-semibold text-[#0F5132]">{{ $mutationRequest->temp_permit_expires_at ? $mutationRequest->temp_permit_expires_at->format('d M Y') : 'Belum Diterbitkan' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-600">Status Cek Fisik &amp; Kode Audit</dt>
                                @php
                                    $physicalHash = $mutationRequest->physical_check_hash;
                                    $shortIntegrityCode = $physicalHash
                                        ? implode('-', str_split(strtoupper(substr($physicalHash, 0, 16)), 4))
                                        : null;
                                @endphp
                                <dd class="mt-1.5 rounded-lg border border-slate-200 bg-white p-3">
                                    @if ($physicalHash)
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#B8DDD0] bg-[#ECF6F2] px-2.5 py-0.5 text-xs font-bold text-[#0F5132]">
                                                <span aria-hidden="true">&#10003;</span>
                                                <span>Cek Fisik Terverifikasi</span>
                                            </span>
                                            <span class="font-mono text-xs font-bold text-[#142B4F]">{{ $shortIntegrityCode }}</span>
                                        </div>

                                        <p class="mt-2 text-xs text-slate-600">
                                            Disahkan oleh <strong class="text-[#142B4F]">{{ $mutationRequest->helperOffice?->name ?? 'Samsat Bantuan' }}</strong>@if ($mutationRequest->physical_checked_at) &bull; {{ $mutationRequest->physical_checked_at->format('d M Y H:i') }} WIB @endif
                                        </p>

                                        <details class="mt-2 border-t border-slate-200 pt-2">
                                            <summary class="cursor-pointer select-none rounded text-[11px] font-semibold text-[#0F766E] hover:underline focus:outline-none focus:ring-2 focus:ring-[#0F766E]">
                                                Lihat kode audit penuh
                                            </summary>
                                            <p class="mt-2 rounded border border-slate-200 bg-[#F7F9FB] px-2.5 py-2 font-mono text-[11px] break-all text-slate-700">
                                                {{ $physicalHash }}
                                            </p>
                                        </details>
                                    @else
                                        <p class="text-xs font-semibold text-slate-700">Belum Dilakukan</p>
                                        <p class="mt-0.5 text-[11px] text-slate-600">Menunggu pengesahan gesek rangka dan mesin oleh Samsat Bantuan.</p>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </section>

        {{-- Riwayat Progres Mutasi --}}
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <h2 class="border-b border-slate-200 pb-4 text-lg font-extrabold text-[#142B4F]">Riwayat Progres Mutasi</h2>
            <ol class="mt-5 space-y-5 border-l-2 border-slate-200 pl-5">
                @forelse ($mutationRequest->logs as $log)
                    <li class="relative">
                        <span
                            class="absolute -left-[27px] top-1.5 h-3 w-3 rounded-full border-2 border-white {{ $log->is_sla_overdue ? 'bg-[#991B1B]' : 'bg-[#0F766E]' }}"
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
                        <p class="mt-1 text-sm leading-relaxed text-slate-700">{{ $log->description }}</p>
                        <p class="mt-1 text-xs font-medium text-slate-600">{{ $log->created_at?->format('d M Y H:i') }} WIB</p>
                    </li>
                @empty
                    <li class="text-sm text-slate-600">Belum ada riwayat log.</li>
                @endforelse
            </ol>
        </section>
    </div>
</x-selaras-layout>
