<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2.5 bg-[#991B1B] border border-transparent rounded-lg font-semibold text-sm text-white shadow-xs hover:bg-[#7F1D1D] active:bg-[#7F1D1D] focus:outline-none focus:ring-2 focus:ring-[#991B1B] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
