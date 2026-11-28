@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg font-semibold transition-colors active:translate-y-px focus-visible:outline-2 focus-visible:outline-offset-2 disabled:pointer-events-none disabled:opacity-55 aria-disabled:pointer-events-none aria-disabled:opacity-55';

    $variants = [
        'primary' => 'bg-accent-600 text-paper hover:bg-accent-700 focus-visible:outline-focus',
        'secondary' => 'border border-rule bg-paper text-ink-800 hover:border-ink-300 hover:bg-paper-2 focus-visible:outline-focus',
        'ghost' => 'text-ink-600 hover:bg-paper-2 hover:text-ink-900 focus-visible:outline-focus',
        'danger' => 'border border-danger-200 bg-paper text-danger-700 hover:bg-danger-50 focus-visible:outline-danger-500',
        'dark' => 'bg-ink-900 text-paper hover:bg-ink-800 focus-visible:outline-focus',
        'soft' => 'bg-accent-50 text-accent-800 hover:bg-accent-100 focus-visible:outline-focus',
    ];

    $sizes = [
        'sm' => 'h-8 px-3 text-xs',
        'md' => 'h-10 px-4 text-sm',
        'lg' => 'h-12 px-6 text-base',
        'icon' => 'h-10 w-10',
    ];

    $classes = $base.' '.($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
