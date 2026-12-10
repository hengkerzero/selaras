@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-lg border border-[#B8DDD0] bg-[#ECF6F2] px-4 py-2.5 text-sm font-semibold text-[#0F5132]']) }}>
        {{ $status }}
    </div>
@endif
