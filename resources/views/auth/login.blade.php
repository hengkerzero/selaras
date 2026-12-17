{{-- Halaman masuk SELARAS tata letak terbelah (maskot + form bertumpuk) & Quick Login Demo 1-Klik kondisional --}}
<x-guest-layout :split="true">
    <div class="grid grid-cols-1 md:grid-cols-12">
        {{-- Kolom Kiri: Maskot Resmi SELARAS --}}
        <x-auth-split-mascot
            image="mascot-login"
            alt="Maskot Resmi SELARAS membawa kunci akses portal"
        />

        {{-- Kolom Kanan: Form Autentikasi + Quick Login Demo --}}
        <div class="px-6 py-8 sm:px-10 md:col-span-7 md:py-10">
            <div class="mb-6">
                <p class="text-xs font-bold uppercase tracking-wider text-[#0F766E]">
                    Selamat datang di SELARAS
                </p>
                <h1 id="login-heading" class="mt-1 text-2xl font-extrabold tracking-tight text-[#142B4F] sm:text-3xl">
                    Masuk ke Portal SELARAS
                </h1>
                <p class="mt-1.5 text-sm text-slate-600">
                    Gunakan akun Pemohon atau Petugas Samsat Anda untuk melanjutkan proses mutasi.
                </p>
            </div>

            {{-- Status sesi Breeze (misal setelah reset kata sandi) --}}
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Kotak Input Bertumpuk (Email & Kata Sandi) --}}
                <div>
                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white transition focus-within:border-[#0F766E] focus-within:ring-2 focus-within:ring-[#0F766E]">
                        <div class="border-b border-slate-200">
                            <label for="email" class="sr-only">Alamat Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="Alamat Email (contoh: pemohon@demo.id)"
                                class="block w-full border-0 bg-transparent px-4 py-3.5 text-sm text-[#142B4F] placeholder:text-slate-500 focus:outline-none focus:ring-0"
                            />
                        </div>

                        <x-auth-password-field
                            id="password"
                            name="password"
                            label="Kata Sandi"
                            placeholder="Kata Sandi"
                            autocomplete="current-password"
                        />
                    </div>

                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                </div>

                {{-- Tombol Masuk + Ingat Saya & Lupa Kata Sandi --}}
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-[#0F766E] px-6 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        Masuk
                    </button>

                    <div class="flex flex-wrap items-center gap-4">
                        <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2 select-none">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="h-4 w-4 rounded border-slate-300 text-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                            />
                            <span class="text-xs font-medium text-slate-700 sm:text-sm">Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a
                                href="{{ route('password.request') }}"
                                class="rounded px-1 py-0.5 text-xs font-semibold text-[#0F766E] hover:text-[#115E59] hover:underline focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2 sm:text-sm"
                            >
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            {{-- Panel Quick Login Demo 1-Klik: hanya dirender saat APP_DEMO_MODE=true --}}
            @if (config('app.demo_mode'))
                @php
                    $demoAccounts = [
                        [
                            'key' => 'pemohon',
                            'short_code' => 'PMH',
                            'label' => 'Pemohon Demo',
                            'email' => 'pemohon@demo.id',
                            'meta' => 'Peran: Pemohon',
                            'chip_classes' => 'bg-[#ECF6F2] text-[#0F5132] border-[#B8DDD0]',
                        ],
                        [
                            'key' => 'surabaya',
                            'short_code' => 'SBY-01',
                            'label' => 'Petugas Samsat Surabaya Selatan',
                            'email' => 'petugas.surabaya@demo.id',
                            'meta' => 'SBY-01 • Mutasi Keluar',
                            'chip_classes' => 'bg-[#EEF3F8] text-[#1E3A5F] border-[#CBD5E1]',
                        ],
                        [
                            'key' => 'sleman',
                            'short_code' => 'SLM-01',
                            'label' => 'Petugas Samsat Sleman',
                            'email' => 'petugas.sleman@demo.id',
                            'meta' => 'SLM-01 • Cek Fisik Bantuan',
                            'chip_classes' => 'bg-[#EEF3F8] text-[#1E3A5F] border-[#CBD5E1]',
                        ],
                        [
                            'key' => 'jogja',
                            'short_code' => 'YK-01',
                            'label' => 'Petugas Samsat Kota Yogyakarta',
                            'email' => 'petugas.jogja@demo.id',
                            'meta' => 'YK-01 • Mutasi Masuk',
                            'chip_classes' => 'bg-[#FAF4E6] text-[#92400E] border-[#E6D3A3]',
                        ],
                    ];
                @endphp

                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center" aria-hidden="true">
                        <div class="w-full border-t border-slate-200"></div>
                    </div>
                    <div class="relative flex justify-center">
                        <span class="bg-white px-3 text-xs font-semibold text-slate-600">
                            Masuk Cepat Demo (1-Klik)
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                    @foreach ($demoAccounts as $account)
                        @php
                            $demoAction = \Illuminate\Support\Facades\Route::has('demo.login')
                                ? route('demo.login', $account['key'])
                                : url('/demo-login/'.$account['key']);
                        @endphp

                        <form method="POST" action="{{ $demoAction }}">
                            @csrf
                            <button
                                type="submit"
                                title="{{ $account['label'] }} — {{ $account['meta'] }}"
                                class="group flex h-full w-full items-center gap-2.5 rounded-xl border border-slate-200 bg-[#F7F9FB] px-3 py-2.5 text-left transition hover:border-[#0F766E] hover:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                            >
                                <span class="flex h-8 shrink-0 items-center justify-center rounded-lg border px-2 font-mono text-[10px] font-bold {{ $account['chip_classes'] }}">
                                    {{ $account['short_code'] }}
                                </span>

                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-xs font-bold text-[#142B4F] group-hover:text-[#0F766E]">
                                        {{ $account['label'] }}
                                    </span>
                                    <span class="block truncate text-[11px] text-slate-600">
                                        {{ $account['email'] }}
                                    </span>
                                    <span class="block truncate text-[10px] font-medium text-slate-600">
                                        {{ $account['meta'] }}
                                    </span>
                                </span>
                            </button>
                        </form>
                    @endforeach
                </div>

                @if (\Illuminate\Support\Facades\Route::has('demo.guide'))
                    <div class="mt-3 text-center">
                        <a
                            href="{{ route('demo.guide') }}"
                            class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs font-semibold text-[#0F766E] hover:text-[#115E59] hover:underline focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                            <span>Lihat Panduan Walkthrough Juri &amp; 5 Kasus Uji</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                @endif
            @endif

            @if (Route::has('register'))
                <div class="mt-6 border-t border-slate-200 pt-4 text-sm text-slate-600">
                    Belum punya akun?
                    <a
                        href="{{ route('register') }}"
                        class="font-semibold text-[#0F766E] hover:text-[#115E59] hover:underline focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        Daftar sebagai Pemohon
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-guest-layout>
