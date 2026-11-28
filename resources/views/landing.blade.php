<x-layouts.guest>
    <section class="grid items-center gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-14">
        <div>
            <h1 class="max-w-[16ch] text-4xl font-semibold leading-[1.04] tracking-[-0.035em] text-ink-950 sm:text-5xl lg:text-7xl">
                {{ __('landing.hero_title') }}
            </h1>

            <p class="mt-5 max-w-[54ch] text-base leading-relaxed text-ink-600">
                {{ __('landing.hero_subtitle') }}
            </p>

            <div class="mt-7 flex flex-wrap items-center gap-3">
                @auth
                    <x-ui.button href="{{ route('dashboard') }}" size="lg">
                        {{ __('nav.dashboard') }}
                        <x-ui.icon name="arrow-right" class="h-4 w-4" />
                    </x-ui.button>
                @else
                    <x-ui.button href="{{ route('register') }}" size="lg">
                        {{ __('landing.cta_primary') }}
                        <x-ui.icon name="arrow-right" class="h-4 w-4" />
                    </x-ui.button>
                @endauth

                <x-ui.button href="{{ route('workshop.index') }}" size="lg" variant="secondary">
                    {{ __('landing.cta_secondary') }}
                </x-ui.button>
            </div>

            <dl class="mt-10 grid max-w-lg grid-cols-3 gap-4 border-t border-rule pt-5">
                <div>
                    <dt class="text-sm text-ink-600">{{ __('landing.stats_reports') }}</dt>
                    <dd class="num mt-1 text-2xl font-semibold text-ink-950">{{ $reportsCount }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-ink-600">{{ __('landing.stats_users') }}</dt>
                    <dd class="num mt-1 text-2xl font-semibold text-ink-950">{{ $usersCount }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-ink-600">{{ __('landing.stats_templates') }}</dt>
                    <dd class="num mt-1 text-2xl font-semibold text-ink-950">{{ $templatesCount }}</dd>
                </div>
            </dl>
        </div>

        <div class="min-w-0 rounded-xl border border-rule bg-paper">
            @if ($featured)
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-rule px-5 py-4">
                    <div class="min-w-0">
                        <p class="text-xs text-ink-500">{{ __('landing.featured_title') }}</p>
                        <a href="{{ route('workshop.show', $featured) }}" class="mt-1 block truncate text-base font-semibold text-ink-900 hover:text-accent-800">
                            {{ $featured->title }}
                        </a>
                        <p class="mt-1 text-xs text-ink-500">
                            {{ $featured->user->name }}
                            @if ($featured->periodLabel())
                                <span aria-hidden="true">/</span> {{ $featured->periodLabel() }}
                            @endif
                        </p>
                    </div>
                    <x-ui.badge color="blue">{{ $featured->categoryLabel() }}</x-ui.badge>
                </div>

                <div class="px-5 py-4">
                    @include('partials.mini-report', ['report' => $featured, 'columns' => 4, 'rows' => 6])
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-rule px-5 py-3">
                    <span class="num text-xs text-ink-500">{{ $featured->currency }}</span>
                    <a href="{{ route('workshop.show', $featured) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent-800 hover:text-accent-900">
                        {{ __('landing.open_report') }}
                        <x-ui.icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                </div>
            @else
                <div class="px-5 py-10">
                    <x-ui.empty-state icon="document" :title="__('reports.empty_title')" :text="__('landing.featured_text')">
                        <x-ui.button href="{{ auth()->check() ? route('reports.create') : route('register') }}">
                            {{ __('reports.create') }}
                        </x-ui.button>
                    </x-ui.empty-state>
                </div>
            @endif
        </div>
    </section>

    <section class="mt-16 grid gap-8 border-t border-rule pt-10 lg:grid-cols-[0.7fr_1.3fr] lg:gap-14">
        <div>
            <h2 class="max-w-[20ch] text-2xl font-semibold tracking-[-0.02em] text-ink-950 sm:text-3xl">
                {{ __('landing.how_title') }}
            </h2>
            <p class="mt-3 max-w-[40ch] text-sm leading-relaxed text-ink-600">
                {{ __('landing.anatomy_text') }}
            </p>
        </div>

        <ol class="divide-y divide-rule border-y border-rule">
            @foreach ([
                ['title' => __('landing.step_1'), 'text' => __('landing.step_1_text')],
                ['title' => __('landing.step_2'), 'text' => __('landing.step_2_text')],
                ['title' => __('landing.step_3'), 'text' => __('landing.step_3_text')],
            ] as $index => $step)
                <li class="grid gap-3 py-5 sm:grid-cols-[3rem_1fr] sm:items-baseline">
                    <span class="num text-sm text-ink-400">0{{ $index + 1 }}</span>
                    <div>
                        <h3 class="text-base font-semibold text-ink-900">{{ $step['title'] }}</h3>
                        <p class="mt-1 max-w-[55ch] text-sm leading-relaxed text-ink-600">{{ $step['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="mt-16 grid gap-8 border-t border-rule pt-10 lg:grid-cols-[0.7fr_1.3fr] lg:gap-14">
        <div>
            <h2 class="max-w-[20ch] text-2xl font-semibold tracking-[-0.02em] text-ink-950 sm:text-3xl">
                {{ __('landing.anatomy_title') }}
            </h2>
            <p class="mt-3 max-w-[40ch] text-sm leading-relaxed text-ink-600">
                {{ __('landing.featured_text') }}
            </p>

            <div class="mt-6">
                @auth
                    <x-ui.button href="{{ route('reports.create') }}">{{ __('reports.create') }}</x-ui.button>
                @else
                    <x-ui.button href="{{ route('register') }}">{{ __('landing.cta_primary') }}</x-ui.button>
                @endauth
            </div>
        </div>

        <dl class="divide-y divide-rule border-y border-rule">
            @foreach ([
                ['title' => __('landing.feature_1_title'), 'text' => __('landing.feature_1_text')],
                ['title' => __('landing.feature_2_title'), 'text' => __('landing.feature_2_text')],
                ['title' => __('landing.feature_3_title'), 'text' => __('landing.feature_3_text')],
                ['title' => __('landing.feature_4_title'), 'text' => __('landing.feature_4_text')],
            ] as $feature)
                <div class="grid gap-2 py-5 sm:grid-cols-[14rem_1fr] sm:gap-6">
                    <dt class="text-sm font-semibold text-ink-900">{{ $feature['title'] }}</dt>
                    <dd class="max-w-[60ch] text-sm leading-relaxed text-ink-600">{{ $feature['text'] }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    @if ($published->isNotEmpty())
        <section class="mt-16 border-t border-rule pt-10">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-semibold tracking-[-0.02em] text-ink-950 sm:text-3xl">{{ __('landing.published_title') }}</h2>
                    <p class="mt-2 max-w-[55ch] text-sm leading-relaxed text-ink-600">{{ __('landing.published_text') }}</p>
                </div>
                <a href="{{ route('workshop.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent-800 hover:text-accent-900">
                    {{ __('nav.workshop') }}
                    <x-ui.icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>

            <div class="mt-6 divide-y divide-rule border-y border-rule">
                @foreach ($published as $report)
                    <article class="grid gap-5 py-5 lg:grid-cols-[1fr_1.1fr] lg:items-center lg:gap-10">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-ui.badge color="blue">{{ $report->categoryLabel() }}</x-ui.badge>
                                <span class="num text-xs text-ink-500">{{ $report->currency }}</span>
                            </div>

                            <a href="{{ route('workshop.show', $report) }}" class="mt-2 block text-base font-semibold leading-snug text-ink-900 hover:text-accent-800">
                                {{ $report->title }}
                            </a>
                            <p class="mt-1 truncate text-xs text-ink-500">{{ $report->user->name }}</p>

                            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-ink-500">
                                <span>{{ __('workshop.views') }} <span class="num">{{ $report->views_count }}</span></span>
                                <a href="{{ route('workshop.show', $report) }}" class="font-semibold text-accent-800 hover:text-accent-900">{{ __('workshop.open') }}</a>
                            </div>
                        </div>

                        <div class="min-w-0">
                            @include('partials.mini-report', ['report' => $report, 'columns' => 3, 'rows' => 3])
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.guest>
