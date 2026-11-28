<x-layouts.app :title="__('admin.users')">
    <div>
        <h1 class="text-2xl font-semibold tracking-[-0.02em]">{{ __('admin.users_title') }}</h1>
        <p class="mt-1 text-sm text-ink-600">{{ __('admin.users_subtitle') }}</p>
    </div>

    @include('admin.partials.nav')

    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2 border-y border-rule py-3">
        <div class="relative min-w-56 flex-1">
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-600">
                <x-ui.icon name="search" class="h-4 w-4" />
            </span>
            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="{{ __('admin.search_reports') }}"
                class="min-h-10 w-full rounded-lg border border-ink-300 bg-paper py-2.5 pl-9 pr-3 text-sm placeholder:text-ink-500 focus:border-ink-400 focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60"
            >
        </div>

        <x-ui.button type="submit" variant="secondary">{{ __('common.search') }}</x-ui.button>

        @if (request()->has('q'))
            <a href="{{ route('admin.users.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-ink-600 hover:text-ink-900">
                {{ __('common.reset') }}
            </a>
        @endif
    </form>

    @if ($users->isEmpty())
        <div class="mt-6">
            <x-ui.empty-state icon="user" :title="__('admin.empty_users')" />
        </div>
    @else
        <div class="mt-4 border-y border-rule">
            <div class="scrollbar-thin overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-rule bg-paper-2 text-left text-xs font-medium text-ink-500">
                            <th class="px-4 py-3">{{ __('auth.name') }}</th>
                            <th class="px-4 py-3">{{ __('admin.role') }}</th>
                            <th class="num px-4 py-3 text-center">{{ __('dashboard.stats_reports') }}</th>
                            <th class="px-4 py-3">{{ __('profile.member_since') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule/70">
                        @foreach ($users as $user)
                            @php $isSelf = $user->id === auth()->id(); @endphp
                            <tr class="{{ $user->isBanned() ? 'opacity-60' : '' }}">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <x-ui.avatar :user="$user" />
                                        <div class="min-w-0">
                                            <p class="flex items-center gap-1.5 truncate font-medium text-ink-900">
                                                {{ $user->name }}
                                                @if ($isSelf)
                                                    <span class="text-xs font-normal text-ink-600">({{ __('common.yes') }}: {{ __('nav.profile') }})</span>
                                                @endif
                                            </p>
                                            <p class="truncate text-xs text-ink-600">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @if ($user->isAdmin())
                                            <x-ui.badge color="green">{{ __('admin.role_admin') }}</x-ui.badge>
                                        @else
                                            <x-ui.badge color="gray">{{ __('admin.role_user') }}</x-ui.badge>
                                        @endif

                                        @if ($user->isBanned())
                                            <x-ui.badge color="red">{{ __('admin.banned') }}</x-ui.badge>
                                        @endif
                                    </div>
                                </td>
                                <td class="num px-4 py-3 text-center text-ink-600">{{ $user->reports_count }}</td>
                                <td class="num px-4 py-3 text-xs text-ink-600">{{ $user->created_at->format('d.m.Y') }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center justify-end gap-1">
                                        @unless ($isSelf)
                                            <form method="POST" action="{{ route('admin.users.role', $user) }}">
                                                @csrf
                                                @method('PATCH')
                                                <x-ui.button type="submit" variant="secondary" size="sm">
                                                    <x-ui.icon name="shield" class="h-3.5 w-3.5" />
                                                    {{ $user->isAdmin() ? __('admin.remove_admin') : __('admin.make_admin') }}
                                                </x-ui.button>
                                            </form>

                                            @if ($user->isBanned())
                                                <form method="POST" action="{{ route('admin.users.unban', $user) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <x-ui.button type="submit" variant="soft" size="sm">{{ __('admin.unban') }}</x-ui.button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.users.ban', $user) }}" onsubmit="return confirm(@js(__('admin.confirm_ban')));">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="grid h-8 w-8 place-items-center rounded-lg text-ink-600 transition-colors hover:bg-danger-50 hover:text-danger-600" title="{{ __('admin.ban') }}">
                                                        <x-ui.icon name="ban" class="h-4 w-4" />
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <span class="text-xs text-ink-600">{{ __('admin.cannot_moderate_self') }}</span>
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $users->links() }}
        </div>
    @endif
</x-layouts.app>
