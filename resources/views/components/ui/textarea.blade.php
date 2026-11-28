@props(['label' => null, 'name' => null, 'value' => null, 'error' => null, 'rows' => 4])

@php
    $id = $name ? str_replace(['[', ']', '.'], ['-', '', '-'], $name) : null;
    $value = $value ?? ($name ? old($name) : null);
    $error = $error ?? ($name && $errors->has($name) ? $errors->first($name) : null);
@endphp

<div class="space-y-1.5">
    @if ($label)
        <label @if ($id) for="{{ $id }}" @endif class="block text-sm font-medium text-ink-800">{{ $label }}</label>
    @endif

    <textarea
        @if ($id) id="{{ $id }}" @endif
        @if ($name) name="{{ $name }}" @endif
        rows="{{ $rows }}"
        @if ($error) aria-invalid="true" @endif
        {{ $attributes->merge(['class' => 'block min-h-24 w-full rounded-lg border bg-paper px-3.5 py-2.5 text-sm text-ink-900 transition-colors placeholder:text-ink-500 focus:outline-2 focus:outline-offset-2 disabled:cursor-not-allowed disabled:opacity-60 '.(($error ? 'border-danger-500 focus:border-danger-600 focus:outline-danger-500' : 'border-ink-300 focus:border-ink-400 focus:outline-focus'))]) }}
    >{{ $value }}</textarea>

    @if ($error)
        <p class="text-xs text-danger-700">{{ $error }}</p>
    @endif
</div>
