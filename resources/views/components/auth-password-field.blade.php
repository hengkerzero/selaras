{{-- Baris input kata sandi dalam kotak bertumpuk dengan tombol lihat/sembunyikan berbasis Alpine.js --}}
@props([
    'id',
    'name',
    'label',
    'placeholder' => 'Kata Sandi',
    'autocomplete' => 'current-password',
    'minlength' => null,
    'toggleShowLabel' => 'Tampilkan kata sandi',
    'toggleHideLabel' => 'Sembunyikan kata sandi',
])

<div x-data="{ visible: false }" class="relative flex items-center">
    <label for="{{ $id }}" class="sr-only">{{ $label }}</label>
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        :type="visible ? 'text' : 'password'"
        @if ($minlength !== null) minlength="{{ $minlength }}" @endif
        required
        autocomplete="{{ $autocomplete }}"
        placeholder="{{ $placeholder }}"
        class="block w-full border-0 bg-transparent py-3.5 pl-4 pr-12 text-sm text-[#142B4F] placeholder:text-slate-500 focus:outline-none focus:ring-0"
    />
    <button
        type="button"
        @click="visible = !visible"
        :aria-label="visible ? '{{ $toggleHideLabel }}' : '{{ $toggleShowLabel }}'"
        class="absolute right-2 rounded-lg p-2 text-slate-600 transition hover:bg-[#F7F9FB] hover:text-[#142B4F] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
    >
        <svg x-show="!visible" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
        </svg>
        <svg x-cloak x-show="visible" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
        </svg>
    </button>
</div>
