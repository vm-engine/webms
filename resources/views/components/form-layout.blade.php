{{--
    Shell for the long CMS editors: main column + settings sidebar (side by side from xl,
    stacked below), a full-width `after` slot, and the sticky Back/Save bar. A failed save
    shows an error summary on top (it also covers fields without an inline @error). The
    cmsForm helper (resources/js/cms.js) submits via $wire.save(), reveals the first
    inline error (or the summary) and guards unsaved changes. Sidebar panels sit in an
    @container, so use `@md:grid-cols-2` (not `sm:`) inside them.

    Props: back (url of the Back button), can (canAccess permission string for Save).
    Slots: default (main column), sidebar, after (full width, below the grid).
--}}
@props(['back', 'can'])

<form
    x-data="cmsForm({{ json_encode(__('webms::labels.unsaved_changes_confirm')) }})"
    @submit.prevent="submit()"
>
    @if (isset($errors) && $errors->any())
        <div
            class="mb-5 sm:mb-6"
            role="alert"
            tabindex="-1"
            data-webms-error-summary
        >
            <flux:callout
                variant="danger"
                icon="exclamation-circle"
                :heading="__('webms::labels.fix_errors')"
            >
                <flux:callout.text>
                    <ul class="list-disc ps-5">
                        @foreach ($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </flux:callout.text>
            </flux:callout>
        </div>
    @endif

    <div x-data="cmsLocaleTabs('{{ \VmEngine\WebMS\Support\CmsLocale::primary() }}')">
        <div class="grid items-start gap-5 sm:gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
            <div class="min-w-0 space-y-5 sm:space-y-6">{{ $slot }}</div>
            <aside
                class="@container space-y-5 sm:space-y-6"
                data-webms-form-sidebar
            >{{ $sidebar ?? '' }}</aside>
        </div>

        @isset($after)
            <div class="mt-5 space-y-5 sm:mt-6 sm:space-y-6">{{ $after }}</div>
        @endisset
    </div>

    <div
        class="sticky bottom-4 z-10 mt-6 flex items-center justify-between gap-4 rounded-lg border border-zinc-200 bg-white/90 px-4 py-3 shadow-xs backdrop-blur dark:border-white/10 dark:bg-zinc-900/90"
        data-webms-form-action-bar
    >
        <flux:button
            variant="ghost"
            icon="x-mark"
            :href="$back"
            wire:navigate
        >{{ __('webms::labels.cancel') }}</flux:button>
        <div class="flex items-center gap-3">
            <span
                class="flex items-center gap-2 text-sm text-amber-600 dark:text-amber-400"
                role="status"
                x-show="isDirty"
                x-cloak
            >
                <span class="size-2 rounded-full bg-current"></span>
                {{ __('webms::labels.unsaved_changes') }}
            </span>
            @webmsCan($can)
            <flux:button
                type="submit"
                variant="primary"
                icon="check"
                wire:loading.attr="disabled"
                wire:target="save"
            >{{ __('webms::labels.save') }}</flux:button>
            @endwebmsCan
        </div>
    </div>
</form>
