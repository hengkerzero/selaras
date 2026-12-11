{{-- Latar belakang gelombang berlapis Smart Governance (selaras dengan background_landing_page_selaras.html & anti_slop.md) --}}
@props([
    'topHeight' => 'h-[220px] sm:h-[250px]',
    'showMidCurve' => true,
    'showBottomWave' => true,
])

{{-- Gelombang Deep Institutional Navy Berlapis di Bagian Atas --}}
<div class="pointer-events-none absolute inset-x-0 top-0 {{ $topHeight }} overflow-hidden" aria-hidden="true">
    <svg class="h-full w-full" viewBox="0 0 1440 320" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,0 L1440,0 L1440,255 C1200,295 890,310 560,275 C280,245 120,225 0,195 Z" fill="#142B4F"/>
        <path d="M-40,75 C260,30 520,135 860,105 C1130,82 1300,35 1480,68 L1480,175 C1220,140 1010,210 710,195 C410,180 205,120 -40,165 Z" fill="#FFFFFF" fill-opacity="0.06"/>
        <path d="M0,145 C310,198 590,168 890,210 C1130,242 1300,225 1440,190 L1440,255 C1200,295 890,310 560,275 C280,245 120,225 0,195 Z" fill="#0F766E" fill-opacity="0.22"/>
        <path d="M0,195 C120,225 280,245 560,275 C890,310 1200,295 1440,255 L1440,272 C1190,314 880,326 545,292 C275,262 115,242 0,212 Z" fill="#142B4F" fill-opacity="0.10"/>
        <rect x="92" y="46" width="130" height="32" rx="16" transform="rotate(-18 92 46)" fill="#FFFFFF" fill-opacity="0.06"/>
        <rect x="1195" y="102" width="150" height="36" rx="18" transform="rotate(-22 1195 102)" fill="#5EEAD4" fill-opacity="0.07"/>
        <circle cx="54" cy="118" r="46" stroke="#FFFFFF" stroke-opacity="0.14" stroke-width="2"/>
        <circle cx="1368" cy="82" r="9" stroke="#FFFFFF" stroke-opacity="0.38" stroke-width="2"/>
        <rect x="1312" y="136" width="16" height="16" rx="3" transform="rotate(45 1312 136)" fill="#5EEAD4" fill-opacity="0.22" stroke="#5EEAD4" stroke-opacity="0.60" stroke-width="1.6"/>
    </svg>
</div>

@if ($showMidCurve)
    {{-- Kurva Asimetris Lembut di Margin Kiri & Aksen Kanan untuk Keterbacaan Konten --}}
    <div class="pointer-events-none absolute inset-x-0 top-[240px] bottom-[120px] overflow-hidden" aria-hidden="true">
        <svg class="hidden lg:block absolute top-10 left-0 h-[520px] w-[420px]" viewBox="0 0 420 520" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,10 C120,40 275,90 355,195 C415,275 385,405 260,468 C165,515 70,518 0,520 Z" fill="#EEF3F8"/>
            <path d="M0,45 C105,72 240,120 310,210 C365,280 335,388 220,442 C135,482 55,488 0,492 Z" fill="#E3ECF6" fill-opacity="0.72"/>
            <circle cx="62" cy="405" r="48" stroke="#142B4F" stroke-opacity="0.08" stroke-width="2"/>
        </svg>

        <svg class="hidden lg:block absolute right-8 bottom-24 h-44 w-44 opacity-60" viewBox="0 0 180 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="122" cy="54" r="22" stroke="#CBD5E1" stroke-width="2"/>
            <path d="M44 128V148M34 138H54" stroke="#CBD5E1" stroke-width="2" stroke-linecap="round"/>
            <rect x="132" y="122" width="14" height="14" rx="3" transform="rotate(45 132 122)" fill="#0F766E" fill-opacity="0.16" stroke="#0F766E" stroke-opacity="0.45" stroke-width="1.6"/>
        </svg>
    </div>
@endif

@if ($showBottomWave)
    {{-- Gelombang Bawah Deep Institutional Navy Menyapu ke Footer --}}
    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-32 sm:h-40 overflow-hidden" aria-hidden="true">
        <svg class="h-full w-full" viewBox="0 0 1440 180" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,95 C270,35 520,105 840,68 C1110,36 1295,12 1440,8 L1440,180 L0,180 Z" fill="#142B4F" fill-opacity="0.09"/>
            <path d="M0,112 C280,52 535,118 855,84 C1120,56 1300,32 1440,26 L1440,180 L0,180 Z" fill="#142B4F"/>
            <path d="M-40,145 C310,115 645,165 1015,132 C1210,114 1350,94 1480,88 L1480,180 L-40,180 Z" fill="#FFFFFF" fill-opacity="0.05"/>
        </svg>
    </div>
@endif
