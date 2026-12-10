@can('submitPhysicalCheck', $mutationRequest)
    <section
        x-data="{
            chassisInput: @js(old('chassis_no', '')),
            engineInput: @js(old('engine_no', '')),
            expectedChassis: @js(strtoupper(preg_replace('/\s+/', '', $mutationRequest->vehicle->chassis_no) ?? '')),
            expectedEngine: @js(strtoupper(preg_replace('/\s+/', '', $mutationRequest->vehicle->engine_no) ?? '')),
            fileError: '',
            fileInfo: '',
            normalize(val) {
                return (val || '').toUpperCase().replace(/\s+/g, '');
            },
            get hasChassisMismatch() {
                const c = this.normalize(this.chassisInput);
                return c !== '' && c !== this.expectedChassis;
            },
            get hasEngineMismatch() {
                const e = this.normalize(this.engineInput);
                return e !== '' && e !== this.expectedEngine;
            },
            get hasMismatch() {
                return this.hasChassisMismatch || this.hasEngineMismatch;
            },
            checkFile(event) {
                const input = event.target;
                const file = input.files && input.files[0] ? input.files[0] : null;
                this.fileError = '';
                this.fileInfo = '';
                if (!file) return;

                const ext = (file.name.split('.').pop() || '').toLowerCase();
                if (!['jpg', 'jpeg', 'png', 'pdf'].includes(ext)) {
                    this.fileError = 'Format foto gesek harus JPG, JPEG, PNG, atau PDF.';
                    input.value = '';
                    window.dispatchEvent(new CustomEvent('selaras-toast', { detail: { type: 'warning', message: this.fileError } }));
                    return;
                }
                if (file.size > 2 * 1024 * 1024) {
                    this.fileError = 'Ukuran foto gesek maksimal 2 MB.';
                    input.value = '';
                    window.dispatchEvent(new CustomEvent('selaras-toast', { detail: { type: 'warning', message: this.fileError } }));
                    return;
                }
                this.fileInfo = file.name + ' (' + Math.max(1, Math.round(file.size / 1024)) + ' KB)';
            },
        }"
        class="rounded-xl border border-indigo-200 bg-white p-6 shadow-sm"
    >
        <div class="border-b border-slate-200 pb-4">
            <h2 class="text-lg font-bold text-slate-900">Panel Cek Fisik Bantuan</h2>
            <p class="mt-1 text-sm text-slate-600">
                Cocokkan nomor rangka dan nomor mesin hasil gesek fisik dengan data BPKB. Sistem otomatis membentuk hash SHA-256 saat cocok 100%.
            </p>
        </div>

        <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 p-3.5 text-xs text-slate-700">
            <p class="font-semibold text-slate-900">Rujukan Data BPKB Terdaftar:</p>
            <p class="mt-1">No. Rangka: <span class="font-mono font-bold text-slate-900">{{ $mutationRequest->vehicle->chassis_no }}</span></p>
            <p class="mt-0.5">No. Mesin: <span class="font-mono font-bold text-slate-900">{{ $mutationRequest->vehicle->engine_no }}</span></p>
        </div>

        <form
            method="POST"
            action="{{ route('petugas.mutations.physical-check', $mutationRequest->tracking_code) }}"
            enctype="multipart/form-data"
            class="mt-5 space-y-4"
        >
            @csrf

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="physical_chassis_no" class="block text-sm font-semibold text-slate-800">
                        Nomor Rangka Hasil Gesek
                    </label>
                    <input
                        id="physical_chassis_no"
                        name="chassis_no"
                        type="text"
                        x-model="chassisInput"
                        value="{{ old('chassis_no') }}"
                        placeholder="{{ $mutationRequest->vehicle->chassis_no }}"
                        required
                        class="mt-1 block w-full rounded-lg border-slate-300 font-mono text-sm uppercase text-slate-900 shadow-sm focus:border-indigo-700 focus:ring-2 focus:ring-indigo-700"
                    />
                    <x-input-error :messages="$errors->get('chassis_no')" class="mt-1" />
                </div>

                <div>
                    <label for="physical_engine_no" class="block text-sm font-semibold text-slate-800">
                        Nomor Mesin Hasil Gesek
                    </label>
                    <input
                        id="physical_engine_no"
                        name="engine_no"
                        type="text"
                        x-model="engineInput"
                        value="{{ old('engine_no') }}"
                        placeholder="{{ $mutationRequest->vehicle->engine_no }}"
                        required
                        class="mt-1 block w-full rounded-lg border-slate-300 font-mono text-sm uppercase text-slate-900 shadow-sm focus:border-indigo-700 focus:ring-2 focus:ring-indigo-700"
                    />
                    <x-input-error :messages="$errors->get('engine_no')" class="mt-1" />
                </div>
            </div>

            {{-- Peringatan Mismatch Merah --}}
            <div
                x-show="hasMismatch || {{ $errors->has('chassis_no') ? 'true' : 'false' }}"
                x-cloak
                role="alert"
                class="flex flex-col gap-3 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-900 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <p class="font-bold text-red-900">Ketidaksesuaian Nomor Rangka / Mesin Terdeteksi</p>
                    <p class="mt-0.5 text-xs text-red-800">
                        Hasil gesek fisik tidak cocok dengan data BPKB. Jika terindikasi manipulasi fisik, hentikan proses dengan penolakan permanen.
                    </p>
                </div>
                <button
                    type="button"
                    @click="$dispatch('open-modal', 'confirm-reject-mutation')"
                    class="shrink-0 rounded-lg bg-red-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2"
                >
                    Tolak Permanen
                </button>
            </div>

            <div>
                <label for="foto_gesek" class="block text-sm font-semibold text-slate-800">
                    Unggah Foto Gesek Cek Fisik (JPG/JPEG/PNG/PDF, maks. 2 MB)
                </label>
                <input
                    id="foto_gesek"
                    name="foto_gesek"
                    type="file"
                    accept=".jpg,.jpeg,.png,.pdf"
                    required
                    @change="checkFile($event)"
                    class="mt-1.5 block w-full text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-indigo-800 hover:file:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-indigo-700"
                />
                <p x-show="fileInfo" x-cloak class="mt-1.5 text-xs font-medium text-emerald-700" x-text="fileInfo"></p>
                <p x-show="fileError" x-cloak role="alert" class="mt-1.5 text-xs font-medium text-red-700" x-text="fileError"></p>
                <x-input-error :messages="$errors->get('foto_gesek')" class="mt-1" />
            </div>

            <div class="flex justify-end border-t border-slate-100 pt-4">
                <button
                    type="submit"
                    class="inline-flex items-center rounded-lg bg-selaras-navy px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-selaras-navy-light focus:outline-none focus:ring-2 focus:ring-selaras-navy focus:ring-offset-2"
                >
                    Simpan &amp; Sahkan Hasil Cek Fisik
                </button>
            </div>
        </form>
    </section>
@endcan
