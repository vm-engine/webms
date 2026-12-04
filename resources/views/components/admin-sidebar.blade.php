<flux:sidebar.group :heading="__('webms::menu.be.parent')" class="grid">
    @foreach ($items() as $item)
        <flux:sidebar.item
            :icon="$item['icon']"
            :href="$item['url']"
            :current="$item['active']"
            wire:navigate
        >{{ $item['label'] }}</flux:sidebar.item>
    @endforeach
</flux:sidebar.group>
