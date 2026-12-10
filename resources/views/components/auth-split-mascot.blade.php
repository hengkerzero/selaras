{{-- Kolom kiri ilustrasi maskot SELARAS tanpa wadah berbingkai --}}
@props([
    'image' => 'mascot-login',
    'alt' => 'Maskot Resmi SELARAS menyapa pemohon dan petugas Samsat',
])

<div class="flex items-center justify-center px-6 pt-8 pb-2 md:col-span-5 md:py-8">
    <picture>
        <source srcset="{{ asset("images/{$image}.webp") }}" type="image/webp">
        <img
            src="{{ asset("images/{$image}.png") }}"
            alt="{{ $alt }}"
            class="mx-auto h-auto w-44 object-contain sm:w-52 md:w-64"
            loading="eager"
        >
    </picture>
</div>
