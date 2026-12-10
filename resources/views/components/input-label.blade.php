@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-sm text-[#142B4F]']) }}>
    {{ $value ?? $slot }}
</label>
