{{--
    Admin page heading + breadcrumb trail.
    @param \VmEngine\WebMS\Support\Breadcrumbs|null $breadcrumbs
    The heading text comes from the component root's x-data="{ pageName: … }".
--}}
<div class="mb-5 flex flex-wrap items-center justify-between gap-2 sm:mb-6">
    <flux:heading
        size="xl"
        level="1"
        x-text="pageName"
    />

    <flux:breadcrumbs aria-label="{{ __('webms::labels.breadcrumb') }}">
        @if ($home = config('webms.admin.home_route'))
            <flux:breadcrumbs.item
                :href="route($home)"
                wire:navigate
            >{{ __('webms::labels.dashboard') }}</flux:breadcrumbs.item>
        @endif
        <flux:breadcrumbs.item
            :href="route('webms.admin.index')"
            wire:navigate
        >{{ __('webms::labels.admin_home') }}</flux:breadcrumbs.item>
        @if (isset($breadcrumbs) && $breadcrumbs->hasItems())
            @foreach ($breadcrumbs->items() as $breadcrumb)
                @if ($loop->last)
                    <flux:breadcrumbs.item aria-current="page">{{ $breadcrumb['label'] }}</flux:breadcrumbs.item>
                @else
                    <flux:breadcrumbs.item
                        :href="$breadcrumb['url']"
                        wire:navigate
                    >{{ $breadcrumb['label'] }}</flux:breadcrumbs.item>
                @endif
            @endforeach
        @endif
    </flux:breadcrumbs>
</div>
