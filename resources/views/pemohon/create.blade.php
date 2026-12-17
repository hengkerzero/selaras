@php
    $initialStep = 1;
    if ($errors->hasAny(['ktp', 'stnk', 'bpkb', 'kuitansi'])) {
        $initialStep = 3;
    } elseif ($errors->hasAny(['origin_office_id', 'helper_office_id', 'dest_office_id'])) {
        $initialStep = 2;
    }

    $duplicateMutation = session('duplicate_mutation');
@endphp

<x-selaras-layout title="Ajukan Mutasi Baru">
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-[#142B4F] sm:text-3xl">
                    Formulir Pengajuan Mutasi Kendaraan
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    Lengkapi 3 langkah pengajuan dengan kalkulasi PNBP transparan.
                </p>
            </div>
            <a
                href="{{ route('pemohon.dashboard') }}"
                class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-[#142B4F] shadow-xs transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
            >
                &larr; Kembali ke Pengajuan Saya
            </a>
        </div>
    </x-slot>

    <div
        x-data="{
            step: {{ $initialStep }},
            mutationType: @js(old('mutation_type', 'pindah_domisili')),
            vehicleCategory: @js(old('vehicle_category', 'roda_2_3')),
            originOfficeId: @js((string) old('origin_office_id', '')),
            helperOfficeId: @js((string) old('helper_office_id', '')),
            destOfficeId: @js((string) old('dest_office_id', '')),
            tariffs: @js($tariffs),
            files: { ktp: null, stnk: null, bpkb: null, kuitansi: null },
            fileErrors: { ktp: '', stnk: '', bpkb: '', kuitansi: '' },
            submitting: false,
            get hasSameOriginAndDest() {
                return this.originOfficeId !== '' && this.destOfficeId !== '' && String(this.originOfficeId) === String(this.destOfficeId);
            },
            get currentTariff() {
                return this.tariffs[this.vehicleCategory] || this.tariffs.roda_2_3;
            },
            formatRupiah(amount) {
                return 'Rp' + Number(amount || 0).toLocaleString('id-ID');
            },
            goToStep(target) {
                if (target === 3 && this.hasSameOriginAndDest) {
                    window.dispatchEvent(new CustomEvent('selaras-toast', {
                        detail: { type: 'warning', message: 'Samsat Asal dan Samsat Tujuan harus berbeda.' }
                    }));
                    return;
                }
                this.step = target;
            },
            validateFile(field, event) {
                const input = event.target;
                const file = input.files && input.files[0] ? input.files[0] : null;
                this.fileErrors[field] = '';
                this.files[field] = null;

                if (!file) {
                    return;
                }

                const allowedExt = ['jpg', 'jpeg', 'png', 'pdf'];
                const ext = (file.name.split('.').pop() || '').toLowerCase();
                if (!allowedExt.includes(ext)) {
                    const msg = 'Format file harus JPG, JPEG, PNG, atau PDF.';
                    this.fileErrors[field] = msg;
                    input.value = '';
                    window.dispatchEvent(new CustomEvent('selaras-toast', { detail: { type: 'warning', message: msg } }));
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    const msg = 'Ukuran file maksimal 2 MB.';
                    this.fileErrors[field] = msg;
                    input.value = '';
                    window.dispatchEvent(new CustomEvent('selaras-toast', { detail: { type: 'warning', message: msg } }));
                    return;
                }

                this.files[field] = {
                    name: file.name,
                    sizeKb: Math.max(1, Math.round(file.size / 1024)),
                };
            },
        }"
        class="mx-auto max-w-4xl space-y-8 px-4 py-10 sm:px-6 lg:px-8"
    >
        {{-- Indikator 3 Langkah --}}
        <nav aria-label="Tahapan formulir mutasi" class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <ol class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                @foreach ([1 => 'Layanan & Kendaraan', 2 => 'Rute Samsat & PNBP', 3 => 'Unggah Berkas'] as $num => $label)
                    <li>
                        <button
                            type="button"
                            @click="goToStep({{ $num }})"
                            :aria-current="step === {{ $num }} ? 'step' : null"
                            :class="step === {{ $num }}
                                ? 'border-[#142B4F] bg-[#142B4F] text-white'
                                : (step > {{ $num }}
                                    ? 'border-[#B8DDD0] bg-[#ECF6F2] text-[#0F5132]'
                                    : 'border-slate-200 bg-[#F7F9FB] text-slate-700 hover:bg-white')"
                            class="flex w-full items-center gap-3 rounded-lg border px-3.5 py-2.5 text-left text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                        >
                            <span
                                :class="step === {{ $num }}
                                    ? 'bg-white text-[#142B4F]'
                                    : (step > {{ $num }} ? 'bg-[#0F5132] text-white' : 'bg-slate-200 text-slate-700')"
                                class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-bold"
                            >
                                {{ $num }}
                            </span>
                            <span class="truncate">{{ $label }}</span>
                        </button>
                    </li>
                @endforeach
            </ol>
        </nav>

        {{-- Peringatan Duplikasi Pengajuan Aktif (422) --}}
        @if ($duplicateMutation)
            @php
                $duplicateUrl = (\Illuminate\Support\Facades\Route::has('pemohon.mutations.show') && ($duplicateMutation['is_owner'] ?? false))
                    ? route('pemohon.mutations.show', $duplicateMutation['tracking_code'])
                    : route('public.verify', $duplicateMutation['tracking_code']);
            @endphp
            <div role="alert" class="rounded-xl border border-[#F3C6C6] border-l-4 border-l-[#991B1B] bg-[#FDF2F2] p-4 text-sm text-[#991B1B]">
                <p class="font-bold">Pengajuan Ditolak — Kendaraan Masih Memiliki Mutasi Aktif</p>
                <p class="mt-1 text-slate-700">{{ $errors->first('plate_number') }}</p>
                <a
                    href="{{ $duplicateUrl }}"
                    class="mt-2 inline-flex items-center gap-1 font-bold text-[#991B1B] underline hover:text-[#7F1D1D] focus:outline-none focus:ring-2 focus:ring-[#991B1B]"
                >
                    Lihat Pengajuan Aktif ({{ $duplicateMutation['tracking_code'] }})
                </a>
            </div>
        @elseif ($errors->any())
            <div role="alert" class="rounded-xl border border-[#F3C6C6] border-l-4 border-l-[#991B1B] bg-[#FDF2F2] p-4 text-sm text-[#991B1B]">
                <p class="font-bold">Mohon periksa kembali isian formulir Anda.</p>
                <p class="mt-0.5 text-slate-700">Terdapat data atau berkas yang belum valid. Seluruh isian teks sebelumnya tetap tersimpan.</p>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('pemohon.mutations.store') }}"
            enctype="multipart/form-data"
            @submit="submitting = true"
            class="space-y-6"
        >
            @csrf

            {{-- LANGKAH 1: Jenis Layanan & Data Kendaraan --}}
            <section x-show="step === 1" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                <div class="border-b border-slate-200 pb-4">
                    <h2 class="text-lg font-extrabold text-[#142B4F]">Langkah 1 — Jenis Layanan &amp; Data Kendaraan</h2>
                    <p class="mt-1 text-sm text-slate-600">Pilih jenis mutasi dan pastikan identitas kendaraan sesuai STNK/BPKB.</p>
                </div>

                {{-- Jenis Layanan --}}
                <fieldset class="space-y-3">
                    <legend class="text-sm font-bold text-[#142B4F]">Jenis Layanan Mutasi</legend>
                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                        <label
                            :class="mutationType === 'pindah_domisili' ? 'border-[#0F766E] bg-[#ECF6F2]/50 ring-1 ring-[#0F766E]' : 'border-slate-200 bg-white hover:border-slate-300'"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition-colors"
                        >
                            <input
                                type="radio"
                                name="mutation_type"
                                value="pindah_domisili"
                                x-model="mutationType"
                                class="mt-1 h-4 w-4 border-slate-300 text-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                            />
                            <div>
                                <span class="block text-sm font-bold text-[#142B4F]">Mutasi Pindah Domisili</span>
                                <span class="mt-0.5 block text-xs leading-relaxed text-slate-600">Pemilik kendaraan tetap sama, hanya berpindah wilayah Samsat.</span>
                            </div>
                        </label>

                        <label
                            :class="mutationType === 'balik_nama' ? 'border-[#0F766E] bg-[#ECF6F2]/50 ring-1 ring-[#0F766E]' : 'border-slate-200 bg-white hover:border-slate-300'"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition-colors"
                        >
                            <input
                                type="radio"
                                name="mutation_type"
                                value="balik_nama"
                                x-model="mutationType"
                                class="mt-1 h-4 w-4 border-slate-300 text-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                            />
                            <div>
                                <span class="block text-sm font-bold text-[#142B4F]">Mutasi + Balik Nama</span>
                                <span class="mt-0.5 block text-xs leading-relaxed text-slate-600">Sekaligus ganti kepemilikan (wajib melampirkan Kuitansi Jual Beli).</span>
                            </div>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('mutation_type')" />
                </fieldset>

                {{-- Kategori Kendaraan --}}
                <fieldset class="space-y-3">
                    <legend class="text-sm font-bold text-[#142B4F]">Kategori Kendaraan (Penentu Tarif PNBP)</legend>
                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                        <label
                            :class="vehicleCategory === 'roda_2_3' ? 'border-[#0F766E] bg-[#ECF6F2]/50 ring-1 ring-[#0F766E]' : 'border-slate-200 bg-white hover:border-slate-300'"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition-colors"
                        >
                            <input
                                type="radio"
                                name="vehicle_category"
                                value="roda_2_3"
                                x-model="vehicleCategory"
                                class="mt-1 h-4 w-4 border-slate-300 text-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                            />
                            <div>
                                <span class="block text-sm font-bold text-[#142B4F]">Roda 2 / Roda 3</span>
                                <span class="mt-0.5 block text-xs leading-relaxed text-slate-600">Sepeda motor &amp; kendaraan roda tiga (PNBP Rp535.000).</span>
                            </div>
                        </label>

                        <label
                            :class="vehicleCategory === 'roda_4_plus' ? 'border-[#0F766E] bg-[#ECF6F2]/50 ring-1 ring-[#0F766E]' : 'border-slate-200 bg-white hover:border-slate-300'"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition-colors"
                        >
                            <input
                                type="radio"
                                name="vehicle_category"
                                value="roda_4_plus"
                                x-model="vehicleCategory"
                                class="mt-1 h-4 w-4 border-slate-300 text-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                            />
                            <div>
                                <span class="block text-sm font-bold text-[#142B4F]">Roda 4 atau Lebih</span>
                                <span class="mt-0.5 block text-xs leading-relaxed text-slate-600">Mobil penumpang, SUV, niaga (PNBP Rp925.000).</span>
                            </div>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('vehicle_category')" />
                </fieldset>

                {{-- Data Kendaraan --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="plate_number" class="block text-sm font-semibold text-[#142B4F]">Nomor Polisi Saat Ini</label>
                        <input
                            id="plate_number"
                            name="plate_number"
                            type="text"
                            value="{{ old('plate_number') }}"
                            placeholder="L 4521 XY"
                            required
                            class="mt-1.5 block w-full rounded-lg border-slate-200 bg-white font-mono text-sm uppercase text-[#142B4F] shadow-xs focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                        />
                        <x-input-error :messages="$errors->get('plate_number')" class="mt-1" />
                    </div>

                    <div>
                        <label for="registered_owner_name" class="block text-sm font-semibold text-[#142B4F]">Nama Pemilik Terdaftar / Baru</label>
                        <input
                            id="registered_owner_name"
                            name="registered_owner_name"
                            type="text"
                            value="{{ old('registered_owner_name', auth()->user()->name) }}"
                            required
                            class="mt-1.5 block w-full rounded-lg border-slate-200 bg-white text-sm text-[#142B4F] shadow-xs focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                        />
                        <x-input-error :messages="$errors->get('registered_owner_name')" class="mt-1" />
                    </div>

                    <div>
                        <label for="brand_model" class="block text-sm font-semibold text-[#142B4F]">Merek &amp; Tipe Kendaraan</label>
                        <input
                            id="brand_model"
                            name="brand_model"
                            type="text"
                            value="{{ old('brand_model') }}"
                            placeholder="Honda Vario 160"
                            required
                            class="mt-1.5 block w-full rounded-lg border-slate-200 bg-white text-sm text-[#142B4F] shadow-xs focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                        />
                        <x-input-error :messages="$errors->get('brand_model')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="manufacture_year" class="block text-sm font-semibold text-[#142B4F]">Tahun Pembuatan</label>
                            <input
                                id="manufacture_year"
                                name="manufacture_year"
                                type="number"
                                min="1950"
                                max="{{ (int) date('Y') + 1 }}"
                                value="{{ old('manufacture_year') }}"
                                placeholder="2023"
                                required
                                class="mt-1.5 block w-full rounded-lg border-slate-200 bg-white text-sm text-[#142B4F] shadow-xs focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                            />
                            <x-input-error :messages="$errors->get('manufacture_year')" class="mt-1" />
                        </div>

                        <div>
                            <label for="color" class="block text-sm font-semibold text-[#142B4F]">Warna</label>
                            <input
                                id="color"
                                name="color"
                                type="text"
                                value="{{ old('color') }}"
                                placeholder="Hitam"
                                required
                                class="mt-1.5 block w-full rounded-lg border-slate-200 bg-white text-sm text-[#142B4F] shadow-xs focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                            />
                            <x-input-error :messages="$errors->get('color')" class="mt-1" />
                        </div>
                    </div>

                    <div>
                        <label for="chassis_no" class="block text-sm font-semibold text-[#142B4F]">Nomor Rangka (VIN)</label>
                        <input
                            id="chassis_no"
                            name="chassis_no"
                            type="text"
                            value="{{ old('chassis_no') }}"
                            placeholder="MH1JFZ110PK123456"
                            required
                            class="mt-1.5 block w-full rounded-lg border-slate-200 bg-white font-mono text-sm uppercase text-[#142B4F] shadow-xs focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                        />
                        <x-input-error :messages="$errors->get('chassis_no')" class="mt-1" />
                    </div>

                    <div>
                        <label for="engine_no" class="block text-sm font-semibold text-[#142B4F]">Nomor Mesin</label>
                        <input
                            id="engine_no"
                            name="engine_no"
                            type="text"
                            value="{{ old('engine_no') }}"
                            placeholder="JFZ1E1123456"
                            required
                            class="mt-1.5 block w-full rounded-lg border-slate-200 bg-white font-mono text-sm uppercase text-[#142B4F] shadow-xs focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                        />
                        <x-input-error :messages="$errors->get('engine_no')" class="mt-1" />
                    </div>
                </div>

                <div class="flex justify-end border-t border-slate-200 pt-5">
                    <button
                        type="button"
                        @click="goToStep(2)"
                        class="inline-flex items-center rounded-lg bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        Lanjut ke Rute Samsat &rarr;
                    </button>
                </div>
            </section>

            {{-- LANGKAH 2: Rute 3 Kantor Samsat & Preview PNBP --}}
            <section x-show="step === 2" x-cloak class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                <div class="border-b border-slate-200 pb-4">
                    <h2 class="text-lg font-extrabold text-[#142B4F]">Langkah 2 — Rute Samsat &amp; Preview Biaya PNBP</h2>
                    <p class="mt-1 text-sm text-slate-600">Tentukan Samsat Asal (terdaftar), Samsat Bantuan (lokasi cek fisik), dan Samsat Tujuan.</p>
                </div>

                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label for="origin_office_id" class="block text-sm font-semibold text-[#142B4F]">Samsat Asal (Kantor Terdaftar Saat Ini)</label>
                        <select
                            id="origin_office_id"
                            name="origin_office_id"
                            x-model="originOfficeId"
                            required
                            class="mt-1.5 block w-full rounded-lg border-slate-200 bg-white text-sm text-[#142B4F] shadow-xs focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                        >
                            <option value="">-- Pilih Samsat Asal --</option>
                            @foreach ($offices as $office)
                                <option value="{{ $office->id }}" @selected((string) old('origin_office_id') === (string) $office->id)>
                                    [{{ $office->office_code }}] {{ $office->name }} — {{ $office->city }}, {{ $office->province }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('origin_office_id')" class="mt-1" />
                    </div>

                    <div>
                        <label for="helper_office_id" class="block text-sm font-semibold text-[#142B4F]">Samsat Bantuan (Lokasi Cek Fisik Terdekat)</label>
                        <select
                            id="helper_office_id"
                            name="helper_office_id"
                            x-model="helperOfficeId"
                            required
                            class="mt-1.5 block w-full rounded-lg border-slate-200 bg-white text-sm text-[#142B4F] shadow-xs focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                        >
                            <option value="">-- Pilih Samsat Bantuan Cek Fisik --</option>
                            @foreach ($offices as $office)
                                <option value="{{ $office->id }}" @selected((string) old('helper_office_id') === (string) $office->id)>
                                    [{{ $office->office_code }}] {{ $office->name }} — {{ $office->city }}, {{ $office->province }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-slate-600">
                            Boleh sama dengan Samsat Tujuan jika Anda sudah berada di wilayah Samsat Tujuan.
                        </p>
                        <x-input-error :messages="$errors->get('helper_office_id')" class="mt-1" />
                    </div>

                    <div>
                        <label for="dest_office_id" class="block text-sm font-semibold text-[#142B4F]">Samsat Tujuan (Penerbit STNK/BPKB/TNKB Baru)</label>
                        <select
                            id="dest_office_id"
                            name="dest_office_id"
                            x-model="destOfficeId"
                            required
                            class="mt-1.5 block w-full rounded-lg border-slate-200 bg-white text-sm text-[#142B4F] shadow-xs focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                        >
                            <option value="">-- Pilih Samsat Tujuan --</option>
                            @foreach ($offices as $office)
                                <option value="{{ $office->id }}" @selected((string) old('dest_office_id') === (string) $office->id)>
                                    [{{ $office->office_code }}] {{ $office->name }} — {{ $office->city }}, {{ $office->province }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('dest_office_id')" class="mt-1" />
                    </div>
                </div>

                {{-- Peringatan Inline Asal == Tujuan --}}
                <div
                    x-show="hasSameOriginAndDest"
                    x-cloak
                    role="alert"
                    class="rounded-xl border border-[#F3C6C6] border-l-4 border-l-[#991B1B] bg-[#FDF2F2] p-4 text-sm font-semibold text-[#991B1B]"
                >
                    Samsat Asal dan Samsat Tujuan harus berbeda. Silakan pilih kantor tujuan di wilayah baru.
                </div>

                {{-- Preview Rincian PNBP Pembayaran Terpadu --}}
                <div class="rounded-xl border border-slate-200 bg-[#F7F9FB] p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-sm font-bold text-[#142B4F]">Estimasi PNBP (Penerimaan Negara Bukan Pajak) Tetap</h3>
                        <span
                            class="rounded-full border border-[#CBD5E1] bg-white px-3 py-0.5 text-xs font-bold text-[#1E3A5F]"
                            x-text="vehicleCategory === 'roda_4_plus' ? 'Roda 4 atau Lebih' : 'Roda 2 / Roda 3'"
                        ></span>
                    </div>

                    <dl class="mt-4 space-y-2 text-sm text-slate-700">
                        <div class="flex justify-between">
                            <dt>Kas Samsat Asal (Surat Keterangan Mutasi)</dt>
                            <dd class="font-mono font-bold text-[#142B4F]" x-text="formatRupiah(currentTariff.origin_fee)"></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>Kas Samsat Tujuan — Penerbitan STNK Baru</dt>
                            <dd class="font-mono font-bold text-[#142B4F]" x-text="formatRupiah(currentTariff.dest_stnk)"></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>Kas Samsat Tujuan — Penerbitan TNKB (Pelat Nomor)</dt>
                            <dd class="font-mono font-bold text-[#142B4F]" x-text="formatRupiah(currentTariff.dest_tnkb)"></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>Kas Samsat Tujuan — Penerbitan BPKB Baru</dt>
                            <dd class="font-mono font-bold text-[#142B4F]" x-text="formatRupiah(currentTariff.dest_bpkb)"></dd>
                        </div>
                        <div class="flex justify-between text-[#0F5132]">
                            <dt class="font-semibold">BBNKB II / Bea Balik Nama (UU HKPD)</dt>
                            <dd class="font-mono font-bold" x-text="formatRupiah(currentTariff.bbnkb_ii)"></dd>
                        </div>
                        <div class="flex justify-between border-t border-slate-200 pt-3 text-base font-extrabold text-[#142B4F]">
                            <dt>Total PNBP Tetap (1 Tagihan Terpadu)</dt>
                            <dd class="font-mono text-[#0F766E]" x-text="formatRupiah(currentTariff.total)"></dd>
                        </div>
                    </dl>

                    <div class="mt-3.5 rounded-lg border border-[#E6D3A3] border-l-4 border-l-[#92400E] bg-[#FAF4E6] p-3 text-xs leading-relaxed text-[#142B4F]">
                        <strong class="text-[#92400E]">Catatan Biaya Variabel Daerah:</strong> Di luar PNBP tetap di atas, PKB (Pajak Kendaraan Bermotor), opsen PKB daerah tujuan, SWDKLLJ (Jasa Raharja), dan denda keterlambatan (jika ada) dihitung terpisah oleh Bapenda/Samsat Tujuan.
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-5">
                    <button
                        type="button"
                        @click="goToStep(1)"
                        class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-[#142B4F] transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        &larr; Kembali
                    </button>
                    <button
                        type="button"
                        @click="goToStep(3)"
                        :disabled="hasSameOriginAndDest"
                        :class="hasSameOriginAndDest ? 'cursor-not-allowed bg-slate-300 text-slate-600' : 'bg-[#0F766E] text-white hover:bg-[#115E59]'"
                        class="inline-flex items-center rounded-lg px-5 py-2.5 text-sm font-semibold shadow-xs transition focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        Lanjut ke Unggah Berkas &rarr;
                    </button>
                </div>
            </section>

            {{-- LANGKAH 3: Unggah Berkas Persyaratan --}}
            <section x-show="step === 3" x-cloak class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                <div class="border-b border-slate-200 pb-4">
                    <h2 class="text-lg font-extrabold text-[#142B4F]">Langkah 3 — Unggah Berkas Persyaratan</h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Format yang diterima: <strong class="text-[#142B4F]">JPG, JPEG, PNG, atau PDF</strong> dengan ukuran maksimal <strong class="text-[#142B4F]">2 MB</strong> per berkas. Seluruh file disimpan di penyimpanan privat terproteksi.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4">
                    @foreach ([
                        'ktp' => ['label' => 'KTP Pemohon / Pemilik Baru', 'hint' => 'Scan atau foto e-KTP yang terbaca jelas.'],
                        'stnk' => ['label' => 'STNK Asli (Halaman Depan & Pajak)', 'hint' => 'Pastikan nomor polisi dan rangka terlihat jelas.'],
                        'bpkb' => ['label' => 'BPKB (Halaman Identitas & Pemilik)', 'hint' => 'Foto atau PDF halaman identitas kendaraan pada BPKB.'],
                    ] as $field => $meta)
                        <div class="rounded-xl border border-slate-200 bg-[#F7F9FB] p-4">
                            <label for="file_{{ $field }}" class="block text-sm font-bold text-[#142B4F]">
                                {{ $meta['label'] }} <span class="text-[#991B1B]">*</span>
                            </label>
                            <p class="mt-0.5 text-xs text-slate-600">{{ $meta['hint'] }}</p>
                            <input
                                id="file_{{ $field }}"
                                name="{{ $field }}"
                                type="file"
                                accept=".jpg,.jpeg,.png,.pdf"
                                required
                                @change="validateFile('{{ $field }}', $event)"
                                class="mt-3 block w-full text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-[#142B4F] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                            />
                            <p
                                x-show="files.{{ $field }}"
                                x-cloak
                                class="mt-2 text-xs font-semibold text-[#0F5132]"
                                x-text="files.{{ $field }} ? ('Siap diunggah: ' + files.{{ $field }}.name + ' (' + files.{{ $field }}.sizeKb + ' KB)') : ''"
                            ></p>
                            <p
                                x-show="fileErrors.{{ $field }}"
                                x-cloak
                                role="alert"
                                class="mt-2 text-xs font-semibold text-[#991B1B]"
                                x-text="fileErrors.{{ $field }}"
                            ></p>
                            <x-input-error :messages="$errors->get($field)" class="mt-2" />
                        </div>
                    @endforeach

                    {{-- Kolom Dinamis Kuitansi Jual Beli (Hanya saat balik_nama) --}}
                    <div
                        x-show="mutationType === 'balik_nama'"
                        x-cloak
                        class="rounded-xl border border-[#E6D3A3] border-l-4 border-l-[#92400E] bg-[#FAF4E6] p-4"
                    >
                        <label for="file_kuitansi" class="block text-sm font-bold text-[#142B4F]">
                            Kuitansi Jual Beli Bermeterai <span class="text-[#991B1B]">*</span>
                        </label>
                        <p class="mt-0.5 text-xs text-slate-700">
                            Wajib dilampirkan karena Anda memilih layanan <strong>Mutasi + Balik Nama</strong>.
                        </p>
                        <input
                            id="file_kuitansi"
                            name="kuitansi"
                            type="file"
                            accept=".jpg,.jpeg,.png,.pdf"
                            :required="mutationType === 'balik_nama'"
                            :disabled="mutationType !== 'balik_nama'"
                            @change="validateFile('kuitansi', $event)"
                            class="mt-3 block w-full text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-[#92400E] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-[#78350F] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        />
                        <p
                            x-show="files.kuitansi"
                            x-cloak
                            class="mt-2 text-xs font-semibold text-[#0F5132]"
                            x-text="files.kuitansi ? ('Siap diunggah: ' + files.kuitansi.name + ' (' + files.kuitansi.sizeKb + ' KB)') : ''"
                        ></p>
                        <p
                            x-show="fileErrors.kuitansi"
                            x-cloak
                            role="alert"
                            class="mt-2 text-xs font-semibold text-[#991B1B]"
                            x-text="fileErrors.kuitansi"
                        ></p>
                        <x-input-error :messages="$errors->get('kuitansi')" class="mt-2" />
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-5">
                    <button
                        type="button"
                        @click="goToStep(2)"
                        class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-[#142B4F] transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        &larr; Kembali
                    </button>
                    <button
                        type="submit"
                        :disabled="submitting"
                        class="inline-flex items-center rounded-lg bg-[#0F766E] px-6 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#115E59] disabled:cursor-not-allowed disabled:opacity-60 focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        <span x-text="submitting ? 'Mengirim Pengajuan...' : 'Kirim Pengajuan Mutasi'">Kirim Pengajuan Mutasi</span>
                    </button>
                </div>
            </section>
        </form>
    </div>
</x-selaras-layout>
