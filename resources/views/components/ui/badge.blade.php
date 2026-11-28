@props(['color' => 'gray'])

@php
    $colors = [
        'gray' => 'bg-ink-50 text-ink-700 ring-ink-200',
        'green' => 'bg-accent-50 text-accent-800 ring-accent-200',
        'amber' => 'bg-warning-50 text-warning-700 ring-warning-200',
        'red' => 'bg-danger-50 text-danger-700 ring-danger-200',
        'blue' => 'bg-info-50 text-info-700 ring-info-200',
        'ink' => 'bg-ink-900 text-paper ring-ink-900',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset '.($colors[$color] ?? $colors['gray'])]) }}>
    {{ $slot }}
</span>
