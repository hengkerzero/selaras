{{-- Lencana 9 status mutasi SELARAS + overlay "SLA Overdue" otomatis jika melewati tenggat --}}
@props([
    'status',
    'slaDeadline' => null,
    'isOverdue' => null,
    'showSla' => false,
    'size' => 'sm',
])

@php
    $config = \App\Support\SelarasFormatter::statusConfig($status);
    $overdue = $isOverdue !== null
        ? (bool) $isOverdue
        : \App\Support\SelarasFormatter::isSlaOverdue($slaDeadline);

    $sizeClasses = match ($size) {
        'md' => 'px-3 py-1 text-sm',
        'xs' => 'px-2 py-0.5 text-xs',
        default => 'px-2.5 py-0.5 text-xs',
    };
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex flex-wrap items-center gap-1.5']) }}>
    <span class="inline-flex items-center gap-1.5 rounded-full border font-semibold leading-5 {{ $sizeClasses }} {{ $config['badge_classes'] }}">
        <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $config['dot_classes'] }}" aria-hidden="true"></span>
        <span>{{ $config['label'] }}</span>
    </span>

    @if ($overdue)
        <span class="inline-flex items-center gap-1 rounded-full border border-[#F3C6C6] bg-[#FDF2F2] font-semibold leading-5 text-[#991B1B] {{ $sizeClasses }}">
            <svg class="h-3 w-3 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
            </svg>
            <span>Melewati Batas Waktu</span>
        </span>
    @endif

    @if ($showSla)
        <span class="text-xs font-medium {{ $overdue ? 'text-[#991B1B]' : 'text-slate-600' }}">
            {{ \App\Support\SelarasFormatter::slaRemaining($slaDeadline) }}
        </span>
    @endif
</div>
