{{-- Halaman registrasi khusus Pemohon (Nama, NIK 16 digit unik, No. HP, Email, & Password >= 8 karakter) --}}
<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-900">
            Daftar Akun Pemohon SELARAS
        </h1>
        <p class="mt-1 text-sm text-slate-600">
            Akun yang didaftarkan memiliki peran <strong>Pemohon</strong> untuk mengajukan dan memantau mutasi kendaraan lintas provinsi.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        {{-- Nama Lengkap Pemohon --}}
        <div>
            <label for="name" class="block text-sm font-semibold text-slate-800">
                Nama Lengkap
            </label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                placeholder="Sesuai KTP pemilik kendaraan"
                class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-selaras-navy focus:outline-none focus:ring-2 focus:ring-selaras-navy"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        {{-- Nomor Induk Kependudukan (wajib 16 digit numerik) --}}
        <div>
            <label for="nik" class="block text-sm font-semibold text-slate-800">
                NIK (16 Digit Numerik)
            </label>
            <input
                id="nik"
                name="nik"
                type="text"
                inputmode="numeric"
                maxlength="16"
                pattern="[0-9]{16}"
                value="{{ old('nik') }}"
                required
                placeholder="Contoh: 3578010101010002"
                class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-selaras-navy focus:outline-none focus:ring-2 focus:ring-selaras-navy"
            />
            <p class="mt-1 text-xs text-slate-500">
                Wajib 16 angka sesuai KTP. Pada halaman verifikasi publik, NIK otomatis disamarkan (contoh: 3578********0002).
            </p>
            <x-input-error :messages="$errors->get('nik')" class="mt-1.5" />
        </div>

        {{-- Nomor HP / WhatsApp aktif --}}
        <div>
            <label for="phone" class="block text-sm font-semibold text-slate-800">
                Nomor HP / WhatsApp
            </label>
            <input
                id="phone"
                name="phone"
                type="tel"
                maxlength="20"
                value="{{ old('phone') }}"
                required
                autocomplete="tel"
                placeholder="Contoh: 081234567890"
                class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-selaras-navy focus:outline-none focus:ring-2 focus:ring-selaras-navy"
            />
            <x-input-error :messages="$errors->get('phone')" class="mt-1.5" />
        </div>

        {{-- Alamat Email untuk masuk dan identifikasi akun --}}
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-800">
                Alamat Email
            </label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autocomplete="username"
                placeholder="nama@contoh.id"
                class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-selaras-navy focus:outline-none focus:ring-2 focus:ring-selaras-navy"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        {{-- Kata Sandi minimal 8 karakter --}}
        <div>
            <label for="password" class="block text-sm font-semibold text-slate-800">
                Kata Sandi (Minimal 8 Karakter)
            </label>
            <input
                id="password"
                name="password"
                type="password"
                minlength="8"
                required
                autocomplete="new-password"
                class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-selaras-navy focus:outline-none focus:ring-2 focus:ring-selaras-navy"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        {{-- Konfirmasi Kata Sandi --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-slate-800">
                Konfirmasi Kata Sandi
            </label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                minlength="8"
                required
                autocomplete="new-password"
                class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-selaras-navy focus:outline-none focus:ring-2 focus:ring-selaras-navy"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between">
            <a
                href="{{ route('login') }}"
                class="text-center text-sm font-medium text-slate-600 underline hover:text-selaras-navy focus:outline-none focus:ring-2 focus:ring-selaras-navy"
            >
                Sudah punya akun? Masuk
            </a>

            <button
                type="submit"
                class="inline-flex items-center justify-center rounded-lg bg-selaras-navy px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-selaras-navy-dark focus:outline-none focus:ring-2 focus:ring-selaras-navy focus:ring-offset-2"
            >
                Daftar Pemohon
            </button>
        </div>
    </form>
</x-guest-layout>
