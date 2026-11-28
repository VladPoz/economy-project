@props(['label', 'value', 'icon' => null, 'tone' => null])

<div class="border-t border-rule pt-3">
    <p class="text-sm font-medium text-ink-600">{{ $label }}</p>
    <p class="num mt-1 text-2xl font-semibold text-ink-900">{{ $value }}</p>
</div>
