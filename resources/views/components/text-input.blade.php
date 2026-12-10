@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-lg border-slate-200 bg-white text-sm text-[#142B4F] shadow-xs focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]']) }}>
