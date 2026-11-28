<x-layouts.app :title="__('admin.complaints')">
    <div>
        <h1 class="text-2xl font-semibold tracking-[-0.02em]">{{ __('admin.complaints_title') }}</h1>
        <p class="mt-1 text-sm text-ink-600">{{ __('admin.complaints_subtitle') }}</p>
    </div>

    @include('admin.partials.nav')

    <form method="GET" action="{{ route('admin.complaints.index') }}" class="flex flex-wrap items-center gap-2 border-y border-rule py-3">
        <select name="status" class="min-h-10 rounded-lg border border-ink-300 bg-paper px-3 py-2.5 text-sm focus:border-ink-400 focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60">
            <option value="">{{ __('admin.filter_status') }}: {{ __('common.all') }}</option>
            @foreach (['pending' => 'status_pending', 'resolved' => 'status_resolved', 'dismissed' => 'status_dismissed'] as $value => $key)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ __('admin.'.$key) }}</option>
            @endforeach
        </select>

        <x-ui.button type="submit" variant="secondary">{{ __('common.apply') }}</x-ui.button>

        @if (request()->has('status'))
            <a href="{{ route('admin.complaints.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-ink-600 hover:text-ink-900">
                {{ __('common.reset') }}
            </a>
        @endif
    </form>

    @if ($complaints->isEmpty())
        <div class="mt-6">
            <x-ui.empty-state icon="flag" :title="__('admin.no_complaints')" />
        </div>
    @else
        <div class="mt-4 space-y-3">
            @foreach ($complaints as $complaint)
                <x-ui.card>
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-ui.badge :color="match($complaint->status) { 'pending' => 'amber', 'resolved' => 'green', default => 'gray' }">
                                    {{ $complaint->statusLabel() }}
                                </x-ui.badge>
                                <x-ui.badge color="red">{{ $complaint->reasonLabel() }}</x-ui.badge>
                                <span class="num text-xs text-ink-600">{{ $complaint->created_at->format('d.m.Y H:i') }}</span>
                            </div>

                            <p class="mt-2 text-sm font-semibold text-ink-900">
                                @if ($complaint->report)
                                    {{ $complaint->report->title }}
                                @else
                                    <span class="text-ink-600">{{ __('admin.deleted') }}</span>
                                @endif
                            </p>

                            <p class="mt-0.5 text-xs text-ink-600">
                                {{ __('admin.reporter') }}: {{ $complaint->user?->name ?? '-' }}
                                @if ($complaint->report?->user)
                                    · {{ __('admin.author') }}: {{ $complaint->report->user->name }}
                                @endif
                            </p>

                            @if ($complaint->comment)
                                <p class="mt-2 rounded-xl bg-ink-50 px-3 py-2 text-sm text-ink-600">{{ $complaint->comment }}</p>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            @if ($complaint->report)
                                <a href="{{ route('workshop.show', $complaint->report) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-xl border border-rule bg-paper px-3 py-2 text-xs font-semibold text-ink-600 transition-colors hover:bg-ink-50">
                                    <x-ui.icon name="external" class="h-3.5 w-3.5" />
                                    {{ __('admin.view_report') }}
                                </a>
                            @endif

                            @if ($complaint->status === 'pending')
                                <form method="POST" action="{{ route('admin.complaints.resolve', $complaint) }}">
                                    @csrf
                                    @method('PATCH')
                                    <x-ui.button type="submit" variant="soft" size="sm">
                                        <x-ui.icon name="check" class="h-3.5 w-3.5" />
                                        {{ __('admin.resolve') }}
                                    </x-ui.button>
                                </form>

                                <form method="POST" action="{{ route('admin.complaints.dismiss', $complaint) }}">
                                    @csrf
                                    @method('PATCH')
                                    <x-ui.button type="submit" variant="secondary" size="sm">
                                        <x-ui.icon name="x" class="h-3.5 w-3.5" />
                                        {{ __('admin.dismiss') }}
                                    </x-ui.button>
                                </form>
                            @endif

                            @if ($complaint->report)
                                <form method="POST" action="{{ route('admin.complaints.delete-report', $complaint) }}" onsubmit="return confirm(@js(__('admin.confirm_delete_report')));">
                                    @csrf
                                    @method('DELETE')
                                    <x-ui.button type="submit" variant="danger" size="sm">
                                        <x-ui.icon name="trash" class="h-3.5 w-3.5" />
                                        {{ __('admin.delete_report') }}
                                    </x-ui.button>
                                </form>
                            @endif
                        </div>
                    </div>
                </x-ui.card>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $complaints->links() }}
        </div>
    @endif
</x-layouts.app>
