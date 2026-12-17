@can('uploadPayment', $mutationRequest)
    <section
        x-data="{
            vaNumber: @js((string) ($mutationRequest->virtual_account_no ?? '')),
            copied: false,
            fileError: '',
            fileInfo: '',
            submitting: false,
            async copyVa() {
                if (!this.vaNumber) return;
                try {
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        await navigator.clipboard.writeText(this.vaNumber);
                    } else {
                        const area = document.createElement('textarea');
                        area.value = this.vaNumber;
                        area.setAttribute('readonly', '');
                        area.style.position = 'absolute';
                        area.style.left = '-9999px';
                        document.body.appendChild(area);
                        area.select();
                        document.execCommand('copy');
                        document.body.removeChild(area);
                    }
                    this.copied = true;
                    window.dispatchEvent(new CustomEvent('selaras-toast', {
                        detail: { type: 'success', message: 'Nomor Virtual Account berhasil disalin.' }
                    }));
                    setTimeout(() => { this.copied = false; }, 2500);
                } catch (e) {
                    window.dispatchEvent(new CustomEvent('selaras-toast', {
                        detail: { type: 'warning', message: 'Gagal menyalin otomatis. Silakan salin nomor VA secara manual.' }
                    }));
                }
            },
            checkPaymentFile(event) {
                const input = event.target;
                const file = input.files && input.files[0] ? input.files[0] : null;
                this.fileError = '';
                this.fileInfo = '';
                if (!file) return;

                const ext = (file.name.split('.').pop() || '').toLowerCase();
                if (!['jpg', 'jpeg', 'png', 'pdf'].includes(ext)) {
                    this.fileError = 'Format bukti bayar harus JPG, JPEG, PNG, atau PDF.';
                    input.value = '';
                    window.dispatchEvent(new CustomEvent('selaras-toast', { detail: { type: 'warning', message: this.fileError } }));
                    return;
                }
                if (file.size > 2 * 1024 * 1024) {
                    this.fileError = 'Ukuran bukti bayar maksimal 2 MB.';
                    input.value = '';
                    window.dispatchEvent(new CustomEvent('selaras-toast', { detail: { type: 'warning', message: this.fileError } }));
                    return;
                }
                this.fileInfo = file.name + ' (' + Math.max(1, Math.round(file.size / 1024)) + ' KB)';
            },
        }"
        class="rounded-xl border border-[#E6D3A3] bg-white p-6 shadow-xs"
    >
        <div class="border-b border-slate-200 pb-4">
            <h2 class="text-lg font-extrabold text-[#142B4F]">Tagihan Virtual Account (VA) Terpadu &amp; Pembayaran PNBP</h2>
            <p class="mt-1 text-sm text-slate-600">
                Bayar 1 kode Virtual Account terpadu untuk PNBP (Penerimaan Negara Bukan Pajak) Samsat Asal dan Tujuan, lalu unggah bukti transaksi Anda.
            </p>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Kartu Nomor Virtual Account --}}
            <div class="space-y-4 rounded-xl border border-slate-200 bg-[#F7F9FB] p-5">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#92400E]">Nomor Virtual Account (VA) Terpadu</p>
                    <p class="mt-1 font-mono text-2xl font-extrabold tracking-wider text-[#142B4F]">
                        {{ $mutationRequest->virtual_account_no ?? '-' }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button
                        type="button"
                        @click="copyVa()"
                        class="inline-flex items-center rounded-lg bg-[#142B4F] px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#0F223F] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        <span x-text="copied ? 'Tersalin!' : 'Salin Nomor VA'">Salin Nomor VA</span>
                    </button>
                    <span class="font-mono text-sm font-extrabold text-[#142B4F]">
                        Total: {{ \App\Support\SelarasFormatter::rupiah($mutationRequest->pnbp_total) }}
                    </span>
                </div>

                <dl class="space-y-2 border-t border-slate-200 pt-3.5 text-xs text-slate-700">
                    <div class="flex justify-between">
                        <dt>Kas Samsat Asal ({{ $mutationRequest->originOffice->office_code }})</dt>
                        <dd class="font-mono font-bold text-[#142B4F]">{{ \App\Support\SelarasFormatter::rupiah($pnbpBreakdown['origin_fee']) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Kas Samsat Tujuan — STNK Baru</dt>
                        <dd class="font-mono font-bold text-[#142B4F]">{{ \App\Support\SelarasFormatter::rupiah($pnbpBreakdown['dest_stnk']) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Kas Samsat Tujuan — TNKB (Pelat Nomor)</dt>
                        <dd class="font-mono font-bold text-[#142B4F]">{{ \App\Support\SelarasFormatter::rupiah($pnbpBreakdown['dest_tnkb']) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Kas Samsat Tujuan — BPKB Baru</dt>
                        <dd class="font-mono font-bold text-[#142B4F]">{{ \App\Support\SelarasFormatter::rupiah($pnbpBreakdown['dest_bpkb']) }}</dd>
                    </div>
                    <div class="flex justify-between text-[#0F5132]">
                        <dt>BBNKB II / Bea Balik Nama (UU HKPD)</dt>
                        <dd class="font-mono font-bold">{{ \App\Support\SelarasFormatter::rupiah($pnbpBreakdown['bbnkb_ii']) }}</dd>
                    </div>
                </dl>

                <div class="rounded-lg border border-[#E6D3A3] border-l-4 border-l-[#92400E] bg-[#FAF4E6] p-3 text-xs leading-relaxed text-[#142B4F]">
                    <strong class="text-[#92400E]">Catatan:</strong> PKB (Pajak Kendaraan Bermotor), opsen PKB daerah tujuan, SWDKLLJ (Jasa Raharja), dan denda (jika ada) dibayarkan terpisah sesuai penetapan Bapenda/Samsat Tujuan.
                </div>
            </div>

            {{-- Form Unggah Bukti Pembayaran --}}
            <form
                method="POST"
                action="{{ route('pemohon.mutations.pay', $mutationRequest->tracking_code) }}"
                enctype="multipart/form-data"
                @submit="submitting = true"
                class="flex flex-col justify-between space-y-4 rounded-xl border border-slate-200 bg-white p-5"
            >
                @csrf

                <div class="space-y-3">
                    <h3 class="text-sm font-bold text-[#142B4F]">Konfirmasi Pembayaran VA</h3>
                    <p class="text-xs leading-relaxed text-slate-600">
                        Setelah melakukan transfer ke Virtual Account di samping, unggah struk atau bukti bayar untuk verifikasi Samsat Tujuan (batas waktu 12 jam).
                    </p>

                    <div>
                        <label for="bukti_bayar" class="block text-xs font-semibold text-[#142B4F]">
                            Unggah Bukti Pembayaran (JPG/JPEG/PNG/PDF, maks. 2 MB)
                        </label>
                        <input
                            id="bukti_bayar"
                            name="bukti_bayar"
                            type="file"
                            accept=".jpg,.jpeg,.png,.pdf"
                            required
                            @change="checkPaymentFile($event)"
                            class="mt-2 block w-full text-xs text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-[#142B4F] file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        />
                        <p x-show="fileInfo" x-cloak class="mt-1.5 text-xs font-semibold text-[#0F5132]" x-text="fileInfo"></p>
                        <p x-show="fileError" x-cloak role="alert" class="mt-1.5 text-xs font-semibold text-[#991B1B]" x-text="fileError"></p>
                        <x-input-error :messages="$errors->get('bukti_bayar')" class="mt-1" />
                    </div>
                </div>

                <button
                    type="submit"
                    :disabled="submitting"
                    class="inline-flex w-full items-center justify-center rounded-lg bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#115E59] disabled:cursor-not-allowed disabled:opacity-60 focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                >
                    <span x-text="submitting ? 'Mengirim Bukti Bayar...' : 'Kirim Bukti Pembayaran'">Kirim Bukti Pembayaran</span>
                </button>
            </form>
        </div>
    </section>
@endcan
