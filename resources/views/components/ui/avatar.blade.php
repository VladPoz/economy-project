@props(['user', 'size' => 'h-9 w-9 text-xs'])

<span {{ $attributes->merge(['class' => 'grid shrink-0 place-items-center rounded-full bg-ink-800 font-semibold text-paper '.$size]) }}>
    {{ $user->initials() }}
</span>
