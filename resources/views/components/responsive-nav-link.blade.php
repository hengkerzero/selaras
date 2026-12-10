@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#0F766E] text-start text-base font-semibold text-[#142B4F] bg-[#EEF3F8] focus:outline-none focus:text-[#142B4F] focus:bg-[#EEF3F8] focus:border-[#0F766E] transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-slate-600 hover:text-[#142B4F] hover:bg-[#F7F9FB] hover:border-slate-300 focus:outline-none focus:text-[#142B4F] focus:bg-[#F7F9FB] focus:border-slate-300 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
