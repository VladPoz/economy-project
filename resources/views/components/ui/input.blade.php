@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'value' => null,
    'error' => null,
    'hint' => null,
])

@php
    $id = $name ? str_replace(['[', ']', '.'], ['-', '', '-'], $name) : null;
    $value = $value ?? ($name ? old($name) : null);
    $error = $error ?? ($name && $errors->has($name) ? $errors->first($name) : null);
@endphp

<div class="space-y-1.5">
    @if ($label)
        <label @if ($id) for="{{ $id }}" @endif class="block text-sm font-medium text-ink-800">{{ $label }}</label>
    @endif

    <input
        @if ($id) id="{{ $id }}" @endif
        @if ($name) name="{{ $name }}" @endif
        type="{{ $type }}"
        value="{{ $value }}"
        @if ($error) aria-invalid="true" @if ($id) aria-describedby="{{ $id }}-error" @endif @endif
        {{ $attributes->merge(['class' => 'block min-h-10 w-full rounded-lg border bg-paper px-3.5 py-2.5 text-sm text-ink-900 transition-colors placeholder:text-ink-500 focus:outline-2 focus:outline-offset-2 disabled:cursor-not-allowed disabled:opacity-60 '.(($error ? 'border-danger-500 focus:border-danger-600 focus:outline-danger-500' : 'border-ink-300 focus:border-ink-400 focus:outline-focus'))]) }}
    >

    @if ($hint && ! $error)
        <p class="text-xs text-ink-500">{{ $hint }}</p>
    @endif

    @if ($error)
        <p @if ($id) id="{{ $id }}-error" @endif class="text-xs text-danger-700">{{ $error }}</p>
    @endif
</div>
