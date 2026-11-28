<div x-data="{ open: false, copied: false }">
    <x-ui.button type="button" variant="secondary" @click="open = true">
        <x-ui.icon name="share" class="h-4 w-4" />
        {{ __('reports.share') }}
    </x-ui.button>

    <template x-teleport="body">
        <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-ink-950/50" @click="open = false"></div>

            <div x-ref="panel" x-show="open" x-transition.opacity class="relative w-full max-w-lg rounded-xl bg-paper p-6 shadow-2xl">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold tracking-[-0.01em]">{{ __('reports.share_title') }}</h2>
                        <p class="mt-1 text-sm text-ink-600">{{ __('reports.share_text') }}</p>
                    </div>
                    <button type="button" @click="open = false" class="grid h-8 w-8 place-items-center rounded-md text-ink-500 transition-colors hover:bg-paper-2 hover:text-ink-900" aria-label="{{ __('common.close') }}">
                        <x-ui.icon name="x" class="h-4 w-4" />
                    </button>
                </div>

                <div class="mt-5 space-y-4">
                    <div>
                        <label class="mb-1.5 block text-xs font-medium text-ink-600">{{ __('reports.private_link') }}</label>
                        <div class="flex items-center gap-2">
                            <input x-ref="privateLink" type="text" readonly value="{{ $report->shareUrl() }}" class="num h-10 w-full rounded-lg border border-ink-300 bg-paper-2 px-3 text-xs text-ink-700">
                            <button
                                type="button"
                                @click="navigator.clipboard.writeText($refs.privateLink.value); copied = true; setTimeout(() => copied = false, 2000)"
                                class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-ink-900 text-paper transition-colors hover:bg-ink-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus"
                                title="{{ __('reports.share_copy') }}"
                            >
                                <x-ui.icon name="copy" class="h-4 w-4" />
                                <span class="sr-only">{{ __('reports.share_copy') }}</span>
                            </button>
                        </div>
                    </div>

                    @if ($report->isPublished())
                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-ink-600">{{ __('reports.public_link') }}</label>
                            <div class="flex items-center gap-2">
                                <input x-ref="publicLink" type="text" readonly value="{{ route('workshop.show', $report) }}" class="num h-10 w-full rounded-lg border border-ink-300 bg-paper-2 px-3 text-xs text-ink-700">
                                <button
                                    type="button"
                                    @click="navigator.clipboard.writeText($refs.publicLink.value); copied = true; setTimeout(() => copied = false, 2000)"
                                    class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-ink-900 text-paper transition-colors hover:bg-ink-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus"
                                    title="{{ __('reports.share_copy') }}"
                                >
                                    <x-ui.icon name="copy" class="h-4 w-4" />
                                    <span class="sr-only">{{ __('reports.share_copy') }}</span>
                                </button>
                            </div>
                        </div>
                    @endif

                    <p x-show="copied" x-cloak role="status" class="text-xs font-medium text-accent-700">{{ __('workshop.share_copied') }}</p>
                </div>
            </div>
        </div>
    </template>
</div>
