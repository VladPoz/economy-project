@if (session('success') || session('error'))
    <div class="pointer-events-none fixed right-4 top-20 z-50 flex w-full max-w-sm flex-col gap-2">
        @if (session('success'))
            <div
                x-data="{ show: true }"
                x-show="show"
                x-init="setTimeout(() => show = false, 5000)"
                x-transition.opacity
                role="status"
                aria-live="polite"
                class="pointer-events-auto flex items-start gap-3 rounded-lg border border-accent-200 bg-paper p-4 shadow-lg"
            >
                <x-ui.icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-accent-700" />
                <p class="flex-1 text-sm text-ink-800">{{ session('success') }}</p>
                <button type="button" @click="show = false" class="grid h-8 w-8 place-items-center rounded-md text-ink-500 hover:bg-paper-2 hover:text-ink-900" aria-label="{{ __('common.close') }}">
                    <x-ui.icon name="x" class="h-4 w-4" />
                </button>
            </div>
        @endif

        @if (session('error'))
            <div
                x-data="{ show: true }"
                x-show="show"
                x-init="setTimeout(() => show = false, 7000)"
                x-transition.opacity
                role="alert"
                class="pointer-events-auto flex items-start gap-3 rounded-lg border border-danger-200 bg-paper p-4 shadow-lg"
            >
                <x-ui.icon name="alert" class="mt-0.5 h-4 w-4 shrink-0 text-danger-700" />
                <p class="flex-1 text-sm text-ink-800">{{ session('error') }}</p>
                <button type="button" @click="show = false" class="grid h-8 w-8 place-items-center rounded-md text-ink-500 hover:bg-paper-2 hover:text-ink-900" aria-label="{{ __('common.close') }}">
                    <x-ui.icon name="x" class="h-4 w-4" />
                </button>
            </div>
        @endif
    </div>
@endif
