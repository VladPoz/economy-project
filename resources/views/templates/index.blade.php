@php $layoutComponent = auth()->check() ? 'layouts.app' : 'layouts.guest'; @endphp
<x-dynamic-component :component="$layoutComponent" :title="__('templates.title')">
    <div>
        <h1 class="text-2xl font-semibold tracking-[-0.02em]">{{ __('templates.title') }}</h1>
        <p class="mt-1 max-w-2xl text-sm leading-relaxed text-ink-600">{{ __('templates.subtitle') }}</p>
    </div>

    <div class="mt-6 grid border-t border-rule md:grid-cols-2 md:gap-x-8 xl:grid-cols-3">
        @foreach ($templates as $key => $template)
            @php
                $category = $template['category'] ?? 'other';
                $rowCount = count($template['rows'] ?? []);
                $columnCount = count($template['columns'] ?? []);
            @endphp

            <article class="flex min-w-0 flex-col border-b border-rule py-5">
                <div class="flex items-start justify-between gap-3">
                    <span class="num text-xs text-ink-400">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <x-ui.badge color="blue">{{ __('categories.'.$category) }}</x-ui.badge>
                </div>

                <h2 class="mt-3 text-base font-semibold text-ink-900">{{ __('templates.items.'.$key.'.name') }}</h2>
                <p class="mt-1 flex-1 text-sm leading-relaxed text-ink-600">{{ __('templates.items.'.$key.'.description') }}</p>

                <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1 border-t border-rule pt-3 text-xs text-ink-500">
                    <span><span class="num">{{ $rowCount }}</span> {{ __('builder.row_label') }}</span>
                    <span><span class="num">{{ $columnCount }}</span> {{ __('builder.column_label') }}</span>
                    <span class="num ml-auto">{{ $template['currency'] ?? 'KZT' }}</span>
                </div>

                <div class="mt-4">
                    @auth
                        <form method="POST" action="{{ route('templates.create', $key) }}">
                            @csrf
                            <x-ui.button type="submit" class="w-full">
                                <x-ui.icon name="plus" class="h-4 w-4" />
                                {{ __('templates.use') }}
                            </x-ui.button>
                        </form>
                    @else
                        <x-ui.button href="{{ route('login') }}" class="w-full">
                            <x-ui.icon name="lock" class="h-4 w-4" />
                            {{ __('nav.login') }}
                        </x-ui.button>
                    @endauth
                </div>
            </article>
        @endforeach
    </div>
</x-dynamic-component>
