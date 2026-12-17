<x-selaras-layout title="Kode Lacak Tidak Ditemukan — SELARAS" :minimal="true">
    <div class="mx-auto max-w-xl px-4 py-14 sm:px-6">
        <div class="overflow-hidden rounded-xl border border-slate-200 border-t-4 border-t-[#142B4F] bg-white text-center shadow-sm">
            <div class="space-y-4 p-8">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-lg border border-[#CBD5E1] bg-[#EEF3F8] text-[#142B4F]" aria-hidden="true">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                </div>
                <h1 class="text-xl font-extrabold text-[#142B4F] sm:text-2xl">Kode Lacak Tidak Ditemukan</h1>
                <p class="text-sm leading-relaxed text-slate-600">
                    Kode <span class="font-mono font-bold text-[#142B4F]">{{ $trackingCode }}</span> tidak terdaftar di sistem SELARAS.
                    Pastikan format kode sesuai contoh: <span class="font-mono font-semibold text-[#0F766E]">MUT-2026-XXXXX</span>.
                </p>
                <form action="{{ route('landing') }}" method="GET" class="pt-3">
                    <a
                        href="{{ route('landing') }}"
                        class="inline-flex items-center justify-center rounded-lg bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        Kembali ke Beranda &amp; Cari Ulang
                    </a>
                </form>
            </div>
        </div>
    </div>
</x-selaras-layout>
