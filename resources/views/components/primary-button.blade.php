<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-[#0F766E] border border-transparent rounded-lg font-semibold text-sm text-white shadow-xs hover:bg-[#115E59] focus:bg-[#115E59] active:bg-[#142B4F] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
