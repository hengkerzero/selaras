<x-selaras-layout title="Kode Tracking Tidak Ditemukan — SELARAS">
    <div class="max-w-xl mx-auto px-4 py-12">
        <div class="bg-white border border-slate-200 rounded-xl p-6 text-center shadow-sm space-y-4">
            <h1 class="text-xl font-bold text-slate-900">Kode Tracking Tidak Ditemukan</h1>
            <p class="text-sm text-slate-600">
                Kode <span class="font-mono font-semibold text-slate-900">{{ $trackingCode }}</span> tidak terdaftar di sistem SELARAS.
                Pastikan format kode sesuai contoh: <span class="font-mono">MUT-2026-XXXXX</span>.
            </p>
            <form action="{{ route('landing') }}" method="GET" class="pt-2">
                <a href="{{ route('landing') }}" class="inline-flex items-center px-4 py-2 bg-slate-900 text-white text-sm font-medium rounded-lg hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500">
                    Kembali ke Beranda & Cari Ulang
                </a>
            </form>
        </div>
    </div>
</x-selaras-layout>
