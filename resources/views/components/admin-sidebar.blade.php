@php($navItems = $items())

{{-- Visitors without a single CMS permission would otherwise see a bare heading. --}}
@if ($navItems !== [])
    <flux:sidebar.group :heading="__('webms::menu.be.parent')" class="grid">
        @foreach ($navItems as $item)
            <flux:sidebar.item
                :icon="$item['icon']"
                :href="$item['url']"
                :current="$item['active']"
                wire:navigate
            >{{ $item['label'] }}</flux:sidebar.item>
        @endforeach
    </flux:sidebar.group>
@endif
