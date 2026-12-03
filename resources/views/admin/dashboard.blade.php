<x-layouts.app :title="__('admin.title')">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-[-0.02em]">{{ __('admin.dashboard') }}</h1>
            <p class="mt-1 text-sm text-ink-600">{{ __('admin.title') }}</p>
        </div>
    </div>

    @include('admin.partials.nav')

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat-card :label="__('admin.stats_pending')" :value="$stats['pending']" icon="flag" tone="amber" />
        <x-ui.stat-card :label="__('admin.stats_reports')" :value="$stats['reports']" icon="document" tone="ink" />
        <x-ui.stat-card :label="__('admin.stats_published')" :value="$stats['published']" icon="globe" tone="green" />
        <x-ui.stat-card :label="__('admin.stats_users')" :value="$stats['users']" icon="user" tone="blue" />
    </div>

    <x-ui.card class="mt-6" padding="p-0">
        <div class="flex items-center justify-between gap-3 border-b border-rule px-5 py-4">
            <h2 class="text-base font-semibold">{{ __('admin.recent_complaints') }}</h2>
            <a href="{{ route('admin.complaints.index') }}" class="text-sm font-medium text-accent-700 hover:text-accent-800">
                {{ __('common.more') }}
            </a>
        </div>

        @if ($recent->isEmpty())
            <div class="p-5">
                <x-ui.empty-state icon="flag" :title="__('admin.no_complaints')" />
            </div>
        @else
            <div class="divide-y divide-rule border-y border-rule">
                @foreach ($recent as $complaint)
<<<<<<< HEAD
                    <div class="flex flex-wrap items-center gap-4 py-3.5">
=======
                    <div class="flex flex-wrap items-center gap-4 py-3.5 px-5">
>>>>>>> 7351841 (03.12.26 fixed UI)
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-ink-900">
                                {{ $complaint->report?->title ?? __('admin.deleted') }}
                            </p>
                            <p class="mt-0.5 flex flex-wrap items-center gap-x-2 truncate text-xs text-ink-500">
                                <span>{{ $complaint->reasonLabel() }}</span>
                                <span aria-hidden="true">/</span>
                                <span>{{ $complaint->user?->name }}</span>
                            </p>
                        </div>

                        <x-ui.badge :color="match($complaint->status) { 'pending' => 'amber', 'resolved' => 'green', default => 'gray' }">
                            {{ $complaint->statusLabel() }}
                        </x-ui.badge>

                        <span class="num text-xs text-ink-500">{{ $complaint->created_at->format('d.m.Y') }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </x-ui.card>
</x-layouts.app>
