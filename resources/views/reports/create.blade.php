<x-layouts.app :title="__('reports.create_title')">
<<<<<<< HEAD
    <div class="max-w-3xl">
=======
    <div>
>>>>>>> 7351841 (03.12.26 fixed UI)
        <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-600 hover:text-ink-800">
            <x-ui.icon name="chevron-left" class="h-4 w-4" />
            {{ __('builder.back') }}
        </a>

        <div class="mt-4">
            <h1 class="text-2xl font-semibold tracking-[-0.02em]">{{ __('reports.create_title') }}</h1>
            <p class="mt-1 text-sm text-ink-600">{{ __('reports.create_subtitle') }}</p>
        </div>

        <x-ui.card class="mt-6">
            <form method="POST" action="{{ route('reports.store') }}" class="space-y-5">
                @csrf

                <x-ui.input :label="__('reports.form_title')" name="title" :placeholder="__('reports.form_title_placeholder')" required autofocus />
                <x-ui.textarea :label="__('reports.form_description')" name="description" :placeholder="__('reports.form_description_placeholder')" :rows="3" />

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.select :label="__('reports.form_category')" name="category">
                        @foreach (['pnl', 'balance', 'cashflow', 'budget', 'forecast', 'other'] as $category)
                            <option value="{{ $category }}" @selected(old('category', 'other') === $category)>{{ __('categories.'.$category) }}</option>
                        @endforeach
                    </x-ui.select>

                    <x-ui.select :label="__('reports.form_currency')" name="currency">
                        @foreach (['KZT', 'RUB', 'USD', 'EUR'] as $currency)
                            <option value="{{ $currency }}" @selected(old('currency', 'KZT') === $currency)>{{ $currency }}</option>
                        @endforeach
                    </x-ui.select>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input :label="__('reports.form_period_start')" name="period_start" type="date" />
                    <x-ui.input :label="__('reports.form_period_end')" name="period_end" type="date" />
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-rule pt-5">
                    <x-ui.button href="{{ route('reports.index') }}" variant="ghost">{{ __('common.cancel') }}</x-ui.button>
                    <x-ui.button type="submit">{{ __('common.create') }}</x-ui.button>
                </div>
            </form>
        </x-ui.card>

        <div class="mt-4 rounded-xl border border-rule bg-paper p-4 text-sm text-ink-600">
            {{ __('templates.subtitle') }}
            <a href="{{ route('templates.index') }}" class="font-semibold text-accent-700 hover:text-accent-800">{{ __('nav.templates') }}</a>
        </div>
    </div>
</x-layouts.app>
