@props(['icon' => 'document', 'title', 'text' => null])

<div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-rule bg-paper-2/40 px-6 py-12 text-center">
    <x-ui.icon :name="$icon" class="h-6 w-6 text-ink-400" />
    <h2 class="mt-3 text-base font-semibold text-ink-900">{{ $title }}</h2>
    @if ($text)
        <p class="mt-1 max-w-md text-sm leading-relaxed text-ink-600">{{ $text }}</p>
    @endif
    @if (! $slot->isEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
