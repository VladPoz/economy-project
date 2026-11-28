@auth
    @if ($report->isPublished() && ! $report->isOwnedBy(auth()->user()))
        @if ($complained)
            <span class="inline-flex h-10 items-center gap-1.5 rounded-lg border border-warning-200 bg-warning-50 px-3 text-sm font-semibold text-warning-700" title="{{ __('workshop.complaint_already') }}">
                <x-ui.icon name="flag" class="h-4 w-4" />
                {{ __('common.report_abuse') }}
            </span>
        @else
            <div x-data="{ open: false }">
                <button
                    type="button"
                    @click="open = true"
                    class="inline-flex h-10 items-center gap-1.5 rounded-lg border border-ink-300 bg-paper px-3 text-sm font-semibold text-ink-700 transition-colors hover:border-warning-200 hover:bg-warning-50 hover:text-warning-700"
                >
                    <x-ui.icon name="flag" class="h-4 w-4" />
                    {{ __('common.report_abuse') }}
                </button>

                <template x-teleport="body">
                    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
                        <div class="absolute inset-0 bg-ink-950/50" @click="open = false"></div>

                        <div class="relative w-full max-w-md rounded-xl bg-paper p-6 shadow-2xl">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h2 class="text-lg font-semibold tracking-[-0.01em]">{{ __('workshop.complaint_title') }}</h2>
                                    <p class="mt-1 text-sm text-ink-600">{{ __('workshop.complaint_text') }}</p>
                                </div>
                                <button type="button" @click="open = false" class="grid h-8 w-8 place-items-center rounded-md text-ink-500 transition-colors hover:bg-paper-2 hover:text-ink-900" aria-label="{{ __('common.close') }}">
                                    <x-ui.icon name="x" class="h-4 w-4" />
                                </button>
                            </div>

                            <form method="POST" action="{{ route('reports.complaints', $report) }}" class="mt-5 space-y-4">
                                @csrf

                                <x-ui.select :label="__('workshop.complaint_reason')" name="reason">
                                    @foreach (['spam', 'offensive', 'inaccurate', 'copyright', 'other'] as $reason)
                                        <option value="{{ $reason }}">{{ __('complaints.'.$reason) }}</option>
                                    @endforeach
                                </x-ui.select>

                                <x-ui.textarea :label="__('workshop.complaint_comment')" name="comment" :placeholder="__('workshop.complaint_comment_placeholder')" :rows="3" />

                                <div class="flex justify-end gap-2">
                                    <x-ui.button type="button" variant="ghost" @click="open = false">{{ __('common.cancel') }}</x-ui.button>
                                    <x-ui.button type="submit">{{ __('workshop.complaint_submit') }}</x-ui.button>
                                </div>
                            </form>
                        </div>
                    </div>
                </template>
            </div>
        @endif
    @endif
@endauth
