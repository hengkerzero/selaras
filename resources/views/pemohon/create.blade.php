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
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Formulir Pengajuan Mutasi Kendaraan</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Lengkapi 3 langkah pengajuan mutasi antar Samsat dengan kalkulasi PNBP transparan.
                </p>
            </div>
            <a
                href="{{ route('pemohon.dashboard') }}"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-selaras-navy"
            >
                Kembali ke Dashboard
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
        class="mx-auto max-w-4xl space-y-6 px-4 py-8 sm:px-6 lg:px-8"
    >
        {{-- Indikator 3 Langkah --}}
        <nav aria-label="Tahapan formulir mutasi" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <ol class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                @foreach ([1 => 'Layanan & Kendaraan', 2 => 'Rute Samsat & PNBP', 3 => 'Unggah Berkas'] as $num => $label)
                    <li>
                        <button
                            type="button"
                            @click="goToStep({{ $num }})"
                            :aria-current="step === {{ $num }} ? 'step' : null"
                            :class="step === {{ $num }}
                                ? 'border-selaras-navy bg-selaras-navy text-white'
                                : (step > {{ $num }}
                                    ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
                                    : 'border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100')"
                            class="flex w-full items-center gap-3 rounded-lg border px-3.5 py-2.5 text-left text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-selaras-navy focus:ring-offset-2"
                        >
                            <span
                                :class="step === {{ $num }}
                                    ? 'bg-white text-selaras-navy'
                                    : (step > {{ $num }} ? 'bg-emerald-700 text-white' : 'bg-slate-200 text-slate-700')"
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
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <p class="font-semibold text-red-900">Pengajuan Ditolak — Kendaraan Masih Memiliki Mutasi Aktif</p>
                <p class="mt-1">{{ $errors->first('plate_number') }}</p>
                <a
                    href="{{ $duplicateUrl }}"
                    class="mt-2 inline-flex items-center gap-1 font-semibold text-red-900 underline hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-700"
                >
                    Lihat Pengajuan Aktif ({{ $duplicateMutation['tracking_code'] }})
                </a>
            </div>
        @elseif ($errors->any())
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <p class="font-semibold text-red-900">Mohon periksa kembali isian formulir Anda.</p>
                <p class="mt-0.5">Terdapat data atau berkas yang belum valid. Seluruh isian teks sebelumnya tetap tersimpan.</p>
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
            <section x-show="step === 1" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Langkah 1 — Jenis Layanan &amp; Data Kendaraan</h2>
                    <p class="mt-1 text-sm text-slate-600">Pilih jenis mutasi dan pastikan identitas kendaraan sesuai STNK/BPKB.</p>
                </div>

                {{-- Jenis Layanan --}}
                <fieldset class="space-y-3">
                    <legend class="text-sm font-semibold text-slate-800">Jenis Layanan Mutasi</legend>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <label
                            :class="mutationType === 'pindah_domisili' ? 'border-selaras-navy bg-slate-50 ring-1 ring-selaras-navy' : 'border-slate-200 bg-white hover:border-slate-300'"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                        >
                            <input
                                type="radio"
                                name="mutation_type"
                                value="pindah_domisili"
                                x-model="mutationType"
                                class="mt-1 h-4 w-4 border-slate-300 text-selaras-navy focus:ring-2 focus:ring-selaras-navy"
                            />
                            <div>
                                <span class="block text-sm font-semibold text-slate-900">Mutasi Pindah Domisili</span>
                                <span class="mt-0.5 block text-xs text-slate-600">Pemilik kendaraan tetap sama, hanya berpindah wilayah Samsat.</span>
                            </div>
                        </label>

                        <label
                            :class="mutationType === 'balik_nama' ? 'border-selaras-navy bg-slate-50 ring-1 ring-selaras-navy' : 'border-slate-200 bg-white hover:border-slate-300'"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                        >
                            <input
                                type="radio"
                                name="mutation_type"
                                value="balik_nama"
                                x-model="mutationType"
                                class="mt-1 h-4 w-4 border-slate-300 text-selaras-navy focus:ring-2 focus:ring-selaras-navy"
                            />
                            <div>
                                <span class="block text-sm font-semibold text-slate-900">Mutasi + Balik Nama</span>
                                <span class="mt-0.5 block text-xs text-slate-600">Sekaligus ganti kepemilikan (wajib melampirkan Kuitansi Jual Beli).</span>
                            </div>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('mutation_type')" />
                </fieldset>

                {{-- Kategori Kendaraan --}}
                <fieldset class="space-y-3">
                    <legend class="text-sm font-semibold text-slate-800">Kategori Kendaraan (Penentu Tarif PNBP)</legend>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <label
                            :class="vehicleCategory === 'roda_2_3' ? 'border-selaras-navy bg-slate-50 ring-1 ring-selaras-navy' : 'border-slate-200 bg-white hover:border-slate-300'"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                        >
                            <input
                                type="radio"
                                name="vehicle_category"
                                value="roda_2_3"
                                x-model="vehicleCategory"
                                class="mt-1 h-4 w-4 border-slate-300 text-selaras-navy focus:ring-2 focus:ring-selaras-navy"
                            />
                            <div>
                                <span class="block text-sm font-semibold text-slate-900">Roda 2 / Roda 3</span>
                                <span class="mt-0.5 block text-xs text-slate-600">Sepeda motor &amp; kendaraan roda tiga (PNBP Rp535.000).</span>
                            </div>
                        </label>

                        <label
                            :class="vehicleCategory === 'roda_4_plus' ? 'border-selaras-navy bg-slate-50 ring-1 ring-selaras-navy' : 'border-slate-200 bg-white hover:border-slate-300'"
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                        >
                            <input
                                type="radio"
                                name="vehicle_category"
                                value="roda_4_plus"
                                x-model="vehicleCategory"
                                class="mt-1 h-4 w-4 border-slate-300 text-selaras-navy focus:ring-2 focus:ring-selaras-navy"
                            />
                            <div>
                                <span class="block text-sm font-semibold text-slate-900">Roda 4 atau Lebih</span>
                                <span class="mt-0.5 block text-xs text-slate-600">Mobil penumpang, SUV, niaga (PNBP Rp925.000).</span>
                            </div>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('vehicle_category')" />
                </fieldset>

                {{-- Data Kendaraan --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="plate_number" class="block text-sm font-semibold text-slate-800">Nomor Polisi Saat Ini</label>
                        <input
                            id="plate_number"
                            name="plate_number"
                            type="text"
                            value="{{ old('plate_number') }}"
                            placeholder="L 4521 XY"
                            required
                            class="mt-1 block w-full rounded-lg border-slate-300 font-mono text-sm uppercase text-slate-900 shadow-sm focus:border-selaras-navy focus:ring-2 focus:ring-selaras-navy"
                        />
                        <x-input-error :messages="$errors->get('plate_number')" class="mt-1" />
                    </div>

                    <div>
                        <label for="registered_owner_name" class="block text-sm font-semibold text-slate-800">Nama Pemilik Terdaftar / Baru</label>
                        <input
                            id="registered_owner_name"
                            name="registered_owner_name"
                            type="text"
                            value="{{ old('registered_owner_name', auth()->user()->name) }}"
                            required
                            class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-selaras-navy focus:ring-2 focus:ring-selaras-navy"
                        />
                        <x-input-error :messages="$errors->get('registered_owner_name')" class="mt-1" />
                    </div>

                    <div>
                        <label for="brand_model" class="block text-sm font-semibold text-slate-800">Merek &amp; Tipe Kendaraan</label>
                        <input
                            id="brand_model"
                            name="brand_model"
                            type="text"
                            value="{{ old('brand_model') }}"
                            placeholder="Honda Vario 160"
                            required
                            class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-selaras-navy focus:ring-2 focus:ring-selaras-navy"
                        />
                        <x-input-error :messages="$errors->get('brand_model')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="manufacture_year" class="block text-sm font-semibold text-slate-800">Tahun Pembuatan</label>
                            <input
                                id="manufacture_year"
                                name="manufacture_year"
                                type="number"
                                min="1950"
                                max="{{ (int) date('Y') + 1 }}"
                                value="{{ old('manufacture_year') }}"
                                placeholder="2023"
                                required
                                class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-selaras-navy focus:ring-2 focus:ring-selaras-navy"
                            />
                            <x-input-error :messages="$errors->get('manufacture_year')" class="mt-1" />
                        </div>

                        <div>
                            <label for="color" class="block text-sm font-semibold text-slate-800">Warna</label>
                            <input
                                id="color"
                                name="color"
                                type="text"
                                value="{{ old('color') }}"
                                placeholder="Hitam"
                                required
                                class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-selaras-navy focus:ring-2 focus:ring-selaras-navy"
                            />
                            <x-input-error :messages="$errors->get('color')" class="mt-1" />
                        </div>
                    </div>

                    <div>
                        <label for="chassis_no" class="block text-sm font-semibold text-slate-800">Nomor Rangka (VIN)</label>
                        <input
                            id="chassis_no"
                            name="chassis_no"
                            type="text"
                            value="{{ old('chassis_no') }}"
                            placeholder="MH1JFZ110PK123456"
                            required
                            class="mt-1 block w-full rounded-lg border-slate-300 font-mono text-sm uppercase text-slate-900 shadow-sm focus:border-selaras-navy focus:ring-2 focus:ring-selaras-navy"
                        />
                        <x-input-error :messages="$errors->get('chassis_no')" class="mt-1" />
                    </div>

                    <div>
                        <label for="engine_no" class="block text-sm font-semibold text-slate-800">Nomor Mesin</label>
                        <input
                            id="engine_no"
                            name="engine_no"
                            type="text"
                            value="{{ old('engine_no') }}"
                            placeholder="JFZ1E1123456"
                            required
                            class="mt-1 block w-full rounded-lg border-slate-300 font-mono text-sm uppercase text-slate-900 shadow-sm focus:border-selaras-navy focus:ring-2 focus:ring-selaras-navy"
                        />
                        <x-input-error :messages="$errors->get('engine_no')" class="mt-1" />
                    </div>
                </div>

                <div class="flex justify-end border-t border-slate-100 pt-4">
                    <button
                        type="button"
                        @click="goToStep(2)"
                        class="inline-flex items-center rounded-lg bg-selaras-navy px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-selaras-navy-light focus:outline-none focus:ring-2 focus:ring-selaras-navy focus:ring-offset-2"
                    >
                        Lanjut ke Rute Samsat
                    </button>
                </div>
            </section>

            {{-- LANGKAH 2: Rute 3 Kantor Samsat & Preview PNBP --}}
            <section x-show="step === 2" x-cloak class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Langkah 2 — Rute Samsat &amp; Preview Biaya PNBP</h2>
                    <p class="mt-1 text-sm text-slate-600">Tentukan Samsat Asal (terdaftar), Samsat Bantuan (lokasi cek fisik), dan Samsat Tujuan.</p>
                </div>

                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label for="origin_office_id" class="block text-sm font-semibold text-slate-800">Samsat Asal (Kantor Terdaftar Saat Ini)</label>
                        <select
                            id="origin_office_id"
                            name="origin_office_id"
                            x-model="originOfficeId"
                            required
                            class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-selaras-navy focus:ring-2 focus:ring-selaras-navy"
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
                        <label for="helper_office_id" class="block text-sm font-semibold text-slate-800">Samsat Bantuan (Lokasi Cek Fisik Terdekat)</label>
                        <select
                            id="helper_office_id"
                            name="helper_office_id"
                            x-model="helperOfficeId"
                            required
                            class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-selaras-navy focus:ring-2 focus:ring-selaras-navy"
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
                        <label for="dest_office_id" class="block text-sm font-semibold text-slate-800">Samsat Tujuan (Penerbit STNK/BPKB/TNKB Baru)</label>
                        <select
                            id="dest_office_id"
                            name="dest_office_id"
                            x-model="destOfficeId"
                            required
                            class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-selaras-navy focus:ring-2 focus:ring-selaras-navy"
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
                    class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-800"
                >
                    Samsat Asal dan Samsat Tujuan harus berbeda. Silakan pilih kantor tujuan di wilayah baru.
                </div>

                {{-- Preview Rincian PNBP Single-Billing --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-sm font-bold text-slate-900">Estimasi PNBP Tetap (Single-Billing)</h3>
                        <span
                            class="rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700"
                            x-text="vehicleCategory === 'roda_4_plus' ? 'Roda 4 atau Lebih' : 'Roda 2 / Roda 3'"
                        ></span>
                    </div>

                    <dl class="mt-4 space-y-2 text-sm text-slate-700">
                        <div class="flex justify-between">
                            <dt>Kas Samsat Asal (Surat Keterangan Mutasi)</dt>
                            <dd class="font-semibold text-slate-900" x-text="formatRupiah(currentTariff.origin_fee)"></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>Kas Samsat Tujuan — Penerbitan STNK Baru</dt>
                            <dd class="font-semibold text-slate-900" x-text="formatRupiah(currentTariff.dest_stnk)"></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>Kas Samsat Tujuan — Penerbitan TNKB (Pelat Nomor)</dt>
                            <dd class="font-semibold text-slate-900" x-text="formatRupiah(currentTariff.dest_tnkb)"></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>Kas Samsat Tujuan — Penerbitan BPKB Baru</dt>
                            <dd class="font-semibold text-slate-900" x-text="formatRupiah(currentTariff.dest_bpkb)"></dd>
                        </div>
                        <div class="flex justify-between text-emerald-700">
                            <dt>BBNKB Penyerahan II (UU HKPD)</dt>
                            <dd class="font-bold" x-text="formatRupiah(currentTariff.bbnkb_ii)"></dd>
                        </div>
                        <div class="flex justify-between border-t border-slate-200 pt-2 text-base font-bold text-slate-900">
                            <dt>Total PNBP Tetap Single-Billing</dt>
                            <dd x-text="formatRupiah(currentTariff.total)"></dd>
                        </div>
                    </dl>

                    <p class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-3 text-xs leading-relaxed text-amber-900">
                        <strong>Catatan Biaya Variabel Daerah:</strong> Di luar PNBP tetap di atas, PKB, opsen PKB daerah tujuan, SWDKLLJ, dan denda keterlambatan (jika ada) dihitung terpisah oleh Bapenda/Samsat Tujuan.
                    </p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                    <button
                        type="button"
                        @click="goToStep(1)"
                        class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                    >
                        Kembali
                    </button>
                    <button
                        type="button"
                        @click="goToStep(3)"
                        :disabled="hasSameOriginAndDest"
                        :class="hasSameOriginAndDest ? 'cursor-not-allowed bg-slate-300 text-slate-600' : 'bg-selaras-navy text-white hover:bg-selaras-navy-light'"
                        class="inline-flex items-center rounded-lg px-5 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-selaras-navy focus:ring-offset-2"
                    >
                        Lanjut ke Unggah Berkas
                    </button>
                </div>
            </section>

            {{-- LANGKAH 3: Unggah Berkas Persyaratan --}}
            <section x-show="step === 3" x-cloak class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Langkah 3 — Unggah Berkas Persyaratan</h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Format yang diterima: <strong>JPG, JPEG, PNG, atau PDF</strong> dengan ukuran maksimal <strong>2 MB</strong> per berkas. Seluruh file disimpan di penyimpanan privat terproteksi.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4">
                    @foreach ([
                        'ktp' => ['label' => 'KTP Pemohon / Pemilik Baru', 'hint' => 'Scan atau foto e-KTP yang terbaca jelas.'],
                        'stnk' => ['label' => 'STNK Asli (Halaman Depan & Pajak)', 'hint' => 'Pastikan nomor polisi dan rangka terlihat jelas.'],
                        'bpkb' => ['label' => 'BPKB (Halaman Identitas & Pemilik)', 'hint' => 'Foto atau PDF halaman identitas kendaraan pada BPKB.'],
                    ] as $field => $meta)
                        <div class="rounded-xl border border-slate-200 p-4">
                            <label for="file_{{ $field }}" class="block text-sm font-semibold text-slate-900">
                                {{ $meta['label'] }} <span class="text-red-600">*</span>
                            </label>
                            <p class="mt-0.5 text-xs text-slate-600">{{ $meta['hint'] }}</p>
                            <input
                                id="file_{{ $field }}"
                                name="{{ $field }}"
                                type="file"
                                accept=".jpg,.jpeg,.png,.pdf"
                                required
                                @change="validateFile('{{ $field }}', $event)"
                                class="mt-3 block w-full text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-slate-800 hover:file:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                            />
                            <p
                                x-show="files.{{ $field }}"
                                x-cloak
                                class="mt-2 text-xs font-medium text-emerald-700"
                                x-text="files.{{ $field }} ? ('Siap diunggah: ' + files.{{ $field }}.name + ' (' + files.{{ $field }}.sizeKb + ' KB)') : ''"
                            ></p>
                            <p
                                x-show="fileErrors.{{ $field }}"
                                x-cloak
                                role="alert"
                                class="mt-2 text-xs font-medium text-red-700"
                                x-text="fileErrors.{{ $field }}"
                            ></p>
                            <x-input-error :messages="$errors->get($field)" class="mt-2" />
                        </div>
                    @endforeach

                    {{-- Kolom Dinamis Kuitansi Jual Beli (Hanya saat balik_nama) --}}
                    <div
                        x-show="mutationType === 'balik_nama'"
                        x-cloak
                        class="rounded-xl border border-amber-200 bg-amber-50/40 p-4"
                    >
                        <label for="file_kuitansi" class="block text-sm font-semibold text-slate-900">
                            Kuitansi Jual Beli Bermeterai <span class="text-red-600">*</span>
                        </label>
                        <p class="mt-0.5 text-xs text-slate-600">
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
                            class="mt-3 block w-full text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-amber-100 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-amber-900 hover:file:bg-amber-200 focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                        />
                        <p
                            x-show="files.kuitansi"
                            x-cloak
                            class="mt-2 text-xs font-medium text-emerald-700"
                            x-text="files.kuitansi ? ('Siap diunggah: ' + files.kuitansi.name + ' (' + files.kuitansi.sizeKb + ' KB)') : ''"
                        ></p>
                        <p
                            x-show="fileErrors.kuitansi"
                            x-cloak
                            role="alert"
                            class="mt-2 text-xs font-medium text-red-700"
                            x-text="fileErrors.kuitansi"
                        ></p>
                        <x-input-error :messages="$errors->get('kuitansi')" class="mt-2" />
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                    <button
                        type="button"
                        @click="goToStep(2)"
                        class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                    >
                        Kembali
                    </button>
                    <button
                        type="submit"
                        :disabled="submitting"
                        class="inline-flex items-center rounded-lg bg-selaras-navy px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-selaras-navy-light disabled:cursor-not-allowed disabled:opacity-60 focus:outline-none focus:ring-2 focus:ring-selaras-navy focus:ring-offset-2"
                    >
                        <span x-text="submitting ? 'Mengirim Pengajuan...' : 'Kirim Pengajuan Mutasi'">Kirim Pengajuan Mutasi</span>
                    </button>
                </div>
            </section>
        </form>
    </div>
</x-selaras-layout>
