<x-layouts.app :title="__('profile.title')">
    <div>
        <h1 class="text-2xl font-semibold tracking-[-0.02em]">{{ __('profile.title') }}</h1>
        <p class="mt-1 text-sm text-ink-600">{{ __('profile.subtitle') }}</p>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-ui.card>
                <h2 class="text-base font-semibold">{{ __('profile.title') }}</h2>

                <form method="POST" action="{{ route('profile.update') }}" class="mt-4 space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-ui.input :label="__('profile.name')" name="name" :value="$user->name" required />
                        <x-ui.input :label="__('profile.email')" name="email" type="email" :value="$user->email" required />
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-ui.input :label="__('profile.company')" name="company" :value="$user->company" :placeholder="__('profile.company_placeholder')" />

                        <x-ui.select :label="__('profile.locale')" name="locale">
                            @foreach (['kk', 'ru', 'en'] as $locale)
                                <option value="{{ $locale }}" @selected(old('locale', $user->locale ?? app()->getLocale()) === $locale)>
                                    {{ __('locale.'.$locale) }}
                                </option>
                            @endforeach
                        </x-ui.select>
                    </div>

                    <x-ui.textarea :label="__('profile.bio')" name="bio" :value="$user->bio" :placeholder="__('profile.bio_placeholder')" :rows="3" />

                    <div class="flex justify-end border-t border-rule pt-4">
                        <x-ui.button type="submit">{{ __('profile.save') }}</x-ui.button>
                    </div>
                </form>
            </x-ui.card>

            <x-ui.card>
                <h2 class="text-base font-semibold">{{ __('profile.password_title') }}</h2>

                <form method="POST" action="{{ route('profile.password') }}" class="mt-4 space-y-5">
                    @csrf
                    @method('PUT')

                    <x-ui.input :label="__('profile.current_password')" name="current_password" type="password" autocomplete="current-password" required />

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-ui.input :label="__('profile.new_password')" name="password" type="password" autocomplete="new-password" required />
                        <x-ui.input :label="__('profile.confirm_password')" name="password_confirmation" type="password" autocomplete="new-password" required />
                    </div>

                    <div class="flex justify-end border-t border-rule pt-4">
                        <x-ui.button type="submit">{{ __('profile.change_password') }}</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <div class="space-y-4">
            <x-ui.card class="text-center">
                <div class="flex justify-center">
                    <x-ui.avatar :user="$user" size="h-20 w-20 text-2xl" />
                </div>
                <h3 class="mt-3 text-base font-semibold text-ink-900">{{ $user->name }}</h3>
                <p class="text-xs text-ink-600">{{ $user->email }}</p>

                @if ($user->isAdmin())
                    <div class="mt-3">
                        <x-ui.badge color="green">
                            <x-ui.icon name="shield" class="h-3 w-3" />
                            {{ __('admin.role_admin') }}
                        </x-ui.badge>
                    </div>
                @endif

                <dl class="mt-5 divide-y divide-rule border-t border-rule text-left text-xs">
                    <div class="flex items-center justify-between gap-2 py-2">
                        <dt class="text-ink-600">{{ __('profile.member_since') }}</dt>
                        <dd class="num font-medium text-ink-700">{{ $user->created_at->format('d.m.Y') }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2 py-2">
                        <dt class="text-ink-600">{{ __('dashboard.stats_reports') }}</dt>
                        <dd class="num font-medium text-ink-700">{{ $user->reports()->count() }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2 py-2">
                        <dt class="text-ink-600">{{ __('common.language') }}</dt>
                        <dd class="font-medium text-ink-700">{{ __('locale.'.($user->locale ?? app()->getLocale())) }}</dd>
                    </div>
                </dl>
            </x-ui.card>

            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink-800">{{ __('dashboard.quick') }}</h2>
                <div class="mt-3 divide-y divide-rule border-y border-rule">
                    <a href="{{ route('reports.index') }}" class="flex items-center gap-2.5 py-2.5 text-sm text-ink-700 transition-colors hover:text-ink-950">
                        <x-ui.icon name="document" class="h-4 w-4 text-ink-500" />
                        {{ __('nav.reports') }}
                    </a>
                    <a href="{{ route('workshop.index') }}" class="flex items-center gap-2.5 py-2.5 text-sm text-ink-700 transition-colors hover:text-ink-950">
                        <x-ui.icon name="globe" class="h-4 w-4 text-ink-500" />
                        {{ __('nav.workshop') }}
                    </a>
                    @if ($user->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 py-2.5 text-sm text-ink-700 transition-colors hover:text-ink-950">
                            <x-ui.icon name="shield" class="h-4 w-4 text-ink-500" />
                            {{ __('nav.admin') }}
                        </a>
                    @endif
                </div>
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
