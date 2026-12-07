{{-- Plain (no-card) 2-column grid of custom_view + custom_layout inputs. Expects: $viewModel, $layoutModel, optional $wrapperClass --}}
@webmsDev
<div class="{{ $wrapperClass ?? '' }} grid gap-3 sm:grid-cols-2">
    <flux:field>
<flux:label>{{ __('webms::labels.custom_view') }}</flux:label>
<flux:input type="text" wire:model="{{ $viewModel }}" placeholder="home::templates.my-view" />
<flux:error name="{{ $viewModel }}" />
<flux:description>{{ __('webms::labels.custom_view_help') }}</flux:description>
</flux:field>
    <flux:field>
<flux:label>{{ __('webms::labels.custom_layout') }}</flux:label>
<flux:input type="text" wire:model="{{ $layoutModel }}" placeholder="home::layouts.my-layout" />
<flux:error name="{{ $layoutModel }}" />
<flux:description>{{ __('webms::labels.custom_layout_help') }}</flux:description>
</flux:field>
</div>
@endwebmsDev
