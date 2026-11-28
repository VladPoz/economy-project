@php
    $adminNav = [
        ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => __('admin.dashboard'), 'icon' => 'dashboard'],
        ['route' => 'admin.complaints.index', 'pattern' => 'admin.complaints.*', 'label' => __('admin.complaints'), 'icon' => 'flag'],
        ['route' => 'admin.reports.index', 'pattern' => 'admin.reports.*', 'label' => __('admin.reports'), 'icon' => 'document'],
        ['route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'label' => __('admin.users'), 'icon' => 'user'],
    ];
@endphp

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-1 rounded-xl border border-rule bg-paper p-1">
        @foreach ($adminNav as $item)
            @php $active = request()->routeIs($item['pattern']); @endphp
            <a
                href="{{ route($item['route']) }}"
                class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ $active ? 'bg-ink-900 text-paper' : 'text-ink-600 hover:bg-ink-50 hover:text-ink-900' }}"
            >
                <x-ui.icon :name="$item['icon']" class="h-4 w-4" />
                {{ $item['label'] }}
            </a>
        @endforeach
    </div>

    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-600 hover:text-ink-800">
        <x-ui.icon name="chevron-left" class="h-4 w-4" />
        {{ __('admin.back_to_site') }}
    </a>
</div>
