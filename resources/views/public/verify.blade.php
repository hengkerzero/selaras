<x-selaras-layout title="Verifikasi Publik {{ $mutationRequest->tracking_code }} — SELARAS">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200 pb-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Verifikasi Publik Dokumen Mutasi</p>
                    <h1 class="text-2xl font-bold text-slate-900 mt-1">{{ $mutationRequest->tracking_code }}</h1>
                </div>
                <x-status-badge :status="$mutationRequest->status" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6 text-sm">
                <div class="space-y-2">
                    <h2 class="font-semibold text-slate-800">Identitas Kendaraan & Pemilik</h2>
                    <p><span class="text-slate-500">Nomor Polisi:</span> <span class="font-medium text-slate-900">{{ $mutationRequest->vehicle->plate_number }}</span></p>
                    @if ($mutationRequest->vehicle->new_plate_number)
                        <p><span class="text-slate-500">Pelat Baru:</span> <span class="font-semibold text-emerald-700">{{ $mutationRequest->vehicle->new_plate_number }}</span></p>
                    @endif
                    <p><span class="text-slate-500">Merk / Model:</span> {{ $mutationRequest->vehicle->brand_model }} ({{ $mutationRequest->vehicle->manufacture_year }})</p>
                    <p><span class="text-slate-500">Warna:</span> {{ $mutationRequest->vehicle->color }}</p>
                    <p><span class="text-slate-500">Pemilik:</span> {{ $mutationRequest->user->name }}</p>
                    <p><span class="text-slate-500">NIK Tersamar:</span> <span class="font-mono">{{ $maskedNik }}</span></p>
                </div>

                <div class="space-y-2">
                    <h2 class="font-semibold text-slate-800">Keabsahan e-Fiskal & Cek Fisik</h2>
                    <p><span class="text-slate-500">Nomor e-Fiskal:</span> <span class="font-mono font-medium text-slate-900">{{ $mutationRequest->fiscal_number ?? 'Belum Diterbitkan' }}</span></p>
                    <p><span class="text-slate-500">Masa Berlaku Surat Jalan:</span> {{ $mutationRequest->temp_permit_expires_at ? $mutationRequest->temp_permit_expires_at->format('d M Y') : 'Belum Diterbitkan' }}</p>
                    <p><span class="text-slate-500">Hash Cek Fisik (SHA-256):</span> <span class="font-mono text-xs break-all">{{ $mutationRequest->physical_check_hash ?? 'Belum Tersedia' }}</span></p>
                    <p><span class="text-slate-500">Rute Samsat:</span> {{ $mutationRequest->originOffice->name }} → {{ $mutationRequest->helperOffice->name }} → {{ $mutationRequest->destOffice->name }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900 mb-4">Riwayat Progres Mutasi</h2>
            <ol class="space-y-4">
                @forelse ($mutationRequest->logs as $log)
                    <li class="border-l-2 border-slate-300 pl-4">
                        <p class="text-sm font-semibold text-slate-900">{{ $log->title }}</p>
                        <p class="text-sm text-slate-600">{{ $log->description }}</p>
                        <p class="text-xs text-slate-400 mt-1">{{ $log->created_at?->format('d M Y H:i') }} WIB</p>
                    </li>
                @empty
                    <li class="text-sm text-slate-500">Belum ada riwayat log.</li>
                @endforelse
            </ol>
        </div>
    </div>
</x-selaras-layout>
