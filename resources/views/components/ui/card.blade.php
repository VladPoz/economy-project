@props(['padding' => 'p-5'])

<div {{ $attributes->merge(['class' => 'rounded-xl border border-rule bg-paper '.$padding]) }}>
    {{ $slot }}
</div>
