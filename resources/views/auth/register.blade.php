{{-- Halaman registrasi Pemohon SELARAS tata letak terbelah (maskot + kotak input bertumpuk) --}}
<x-guest-layout :split="true">
    <div class="grid grid-cols-1 md:grid-cols-12">
        {{-- Kolom Kiri: Maskot Resmi SELARAS --}}
        <x-auth-split-mascot
            image="mascot-register"
            alt="Maskot Resmi SELARAS membawa pena pendaftaran pemohon"
        />

        {{-- Kolom Kanan: Formulir Registrasi Pemohon --}}
        <div class="px-6 py-8 sm:px-10 md:col-span-7 md:py-10">
            <div class="mb-6">
                <p class="text-xs font-bold uppercase tracking-wider text-[#0F766E]">
                    Registrasi Akun Pemohon
                </p>
                <h1 id="register-heading" class="mt-1 text-2xl font-extrabold tracking-tight text-[#142B4F] sm:text-3xl">
                    Daftar Akun Pemohon SELARAS
                </h1>
                <p class="mt-1.5 text-sm text-slate-600">
                    Lengkapi data sesuai KTP pemilik kendaraan untuk mengajukan mutasi lintas provinsi.
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                {{-- Kelompok 1: Identitas & Kontak Pemohon --}}
                <div>
                    <div class="overflow-hidden rounded-xl border bg-white transition focus-within:border-[#0F766E] focus-within:ring-2 focus-within:ring-[#0F766E] {{ $errors->hasAny(['name', 'nik', 'phone', 'email']) ? 'border-[#991B1B]' : 'border-slate-200' }}">
                        <div class="border-b border-slate-200">
                            <label for="name" class="sr-only">Nama Lengkap</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Nama Lengkap (sesuai KTP pemilik kendaraan)"
                                class="block w-full border-0 bg-transparent px-4 py-3.5 text-sm text-[#142B4F] placeholder:text-slate-500 focus:outline-none focus:ring-0"
                            />
                        </div>

                        <div class="grid grid-cols-1 divide-y divide-slate-200 border-b border-slate-200 sm:grid-cols-2 sm:divide-x sm:divide-y-0">
                            <div>
                                <label for="nik" class="sr-only">NIK (16 Digit Numerik)</label>
                                <input
                                    id="nik"
                                    name="nik"
                                    type="text"
                                    inputmode="numeric"
                                    maxlength="16"
                                    pattern="[0-9]{16}"
                                    value="{{ old('nik') }}"
                                    required
                                    placeholder="NIK (16 Digit Angka)"
                                    class="block w-full border-0 bg-transparent px-4 py-3.5 font-mono text-sm text-[#142B4F] placeholder:font-sans placeholder:text-slate-500 focus:outline-none focus:ring-0"
                                />
                            </div>
                            <div>
                                <label for="phone" class="sr-only">Nomor HP / WhatsApp</label>
                                <input
                                    id="phone"
                                    name="phone"
                                    type="tel"
                                    maxlength="20"
                                    value="{{ old('phone') }}"
                                    required
                                    autocomplete="tel"
                                    placeholder="No. HP / WhatsApp Aktif"
                                    class="block w-full border-0 bg-transparent px-4 py-3.5 text-sm text-[#142B4F] placeholder:text-slate-500 focus:outline-none focus:ring-0"
                                />
                            </div>
                        </div>

                        <div>
                            <label for="email" class="sr-only">Alamat Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                placeholder="Alamat Email (contoh: nama@contoh.id)"
                                class="block w-full border-0 bg-transparent px-4 py-3.5 text-sm text-[#142B4F] placeholder:text-slate-500 focus:outline-none focus:ring-0"
                            />
                        </div>
                    </div>

                    <p class="mt-2 text-xs text-slate-600">
                        NIK 16 digit wajib sesuai KTP dan disamarkan otomatis pada verifikasi publik.
                    </p>
                    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                    <x-input-error :messages="$errors->get('nik')" class="mt-1.5" />
                    <x-input-error :messages="$errors->get('phone')" class="mt-1.5" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                </div>

                {{-- Kelompok 2: Keamanan Kata Sandi --}}
                <div>
                    <div class="overflow-hidden rounded-xl border bg-white transition focus-within:border-[#0F766E] focus-within:ring-2 focus-within:ring-[#0F766E] {{ $errors->hasAny(['password', 'password_confirmation']) ? 'border-[#991B1B]' : 'border-slate-200' }}">
                        <div class="border-b border-slate-200">
                            <x-auth-password-field
                                id="password"
                                name="password"
                                label="Kata Sandi (Minimal 8 Karakter)"
                                placeholder="Kata Sandi (minimal 8 karakter)"
                                autocomplete="new-password"
                                :minlength="8"
                            />
                        </div>

                        <x-auth-password-field
                            id="password_confirmation"
                            name="password_confirmation"
                            label="Konfirmasi Kata Sandi"
                            placeholder="Ulangi Kata Sandi"
                            autocomplete="new-password"
                            :minlength="8"
                            toggle-show-label="Tampilkan konfirmasi kata sandi"
                            toggle-hide-label="Sembunyikan konfirmasi kata sandi"
                        />
                    </div>

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
                </div>

                {{-- Tombol Daftar + Tautan Masuk --}}
                <div class="flex flex-col-reverse gap-3 pt-1 sm:flex-row sm:items-center sm:justify-between">
                    <a
                        href="{{ route('login') }}"
                        class="rounded px-1 py-1 text-center text-sm font-semibold text-[#0F766E] hover:text-[#115E59] hover:underline focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        Sudah punya akun? Masuk
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-[#0F766E] px-6 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        Daftar Pemohon
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
