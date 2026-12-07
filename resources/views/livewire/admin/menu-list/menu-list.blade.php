<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <div class="space-y-6">
        <x-ui::filter-bar
            :placeholder="__('webms::labels.search')"
            :active="$this->hasActiveFilters()"
            :total="$this->menuList->total()"
            search="q"
        >
            <x-slot:actions>
                @webmsCan('webms.menu.create')
                    <flux:modal.trigger name="menu-form">
                        <flux:button
                            variant="primary"
                            icon="plus"
                            wire:click="$dispatch('reset-menu-form')"
                        >{{ __('webms::labels.add') }}</flux:button>
                    </flux:modal.trigger>
                @endwebmsCan
            </x-slot:actions>
        </x-ui::filter-bar>

        <flux:card class="py-2!">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>{{ __('webms::labels.name') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.position') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.items') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.status') }}</flux:table.column>
                @webmsCan('webms.menu.update|webms.menu.delete')
                <flux:table.column align="end">{{ __('webms::labels.actions') }}</flux:table.column>
                @endwebmsCan
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->menuList as $i => $menu)
                    <flux:table.row :key="'menu-row-'.$menu->id">
                        <flux:table.cell>{{ $menu->name }}</flux:table.cell>
                        <flux:table.cell><code class="text-xs">{{ $menu->position }}</code></flux:table.cell>
                        <flux:table.cell>{{ $menu->items_count }}</flux:table.cell>
                        <flux:table.cell>
                            <x-webms::status-badge :color="$menu->is_active ? 'success' : 'gray'">{{ __($menu->is_active ? 'webms::labels.status_active' : 'webms::labels.status_inactive') }}</x-webms::status-badge>
                        </flux:table.cell>
                        @webmsCan('webms.menu.update|webms.menu.delete')
                        <flux:table.cell>
                            <div class="flex justify-end gap-1 max-sm:gap-3">
                                @webmsCan('webms.menu.update')
                                    <flux:modal.trigger name="menu-form">
                                        <flux:button
                                            size="sm"
                                            variant="ghost"
                                            square
                                            icon="pencil-square"
                                            :aria-label="__('webms::labels.edit')"
                                            wire:click="$dispatch('load-menu', { id: {{ $menu->id }} })"
                                            :tooltip="__('webms::labels.edit')" />
                                    </flux:modal.trigger>
                                    <x-webms::row-link
                                        icon="list-bullet"
                                        :label="__('webms::labels.manage_items')"
                                        :href="route('webms.admin.menu.items', ['menuId' => $menu->id])"
                                    />
                                @endwebmsCan
                                @webmsCan('webms.menu.delete')
                                    <x-ui::confirm-button
                                        method="delete"
                                        :token="$menu->delete_token"
                                        :label="__('webms::labels.delete')"
                                        :title="__('webms::labels.delete_menu_title')"
                                        :message="__('webms::labels.delete_menu_message', ['name' => $menu->name])"
                                        :confirm-text="__('webms::labels.yes_delete')"
                                    />
                                @endwebmsCan
                            </div>
                        </flux:table.cell>
                        @endwebmsCan
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell
                            colspan="5"
                        >
                            <x-webms::empty-list :title="__('webms::labels.empty_menus')" :filtered="$this->hasActiveFilters()">
                                @webmsCan('webms.menu.create')
                                    <flux:modal.trigger name="menu-form">
                                        <flux:button
                                            variant="primary"
                                            icon="plus"
                                            wire:click="$dispatch('reset-menu-form')"
                                        >{{ __('webms::labels.add_menu') }}</flux:button>
                                    </flux:modal.trigger>
                                @endwebmsCan
                            </x-webms::empty-list>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
        </flux:card>

        <x-webms::list-footer :paginator="$this->menuList" />
    </div>

    <flux:modal
        name="menu-form"
        class="md:w-[32rem]"
    >
        <div class="space-y-4">
            <flux:heading size="lg">{{ $form->menu ? __('webms::labels.edit_menu') : __('webms::labels.add_menu') }}</flux:heading>

            <flux:field>
                <flux:label>{{ __('webms::labels.name') }} <span class="text-red-500">*</span></flux:label>
                <flux:input wire:model="form.name" />
                <flux:error name="form.name" />
            </flux:field>
            <flux:field>
                <flux:label>{{ __('webms::labels.position') }} <span class="text-red-500">*</span></flux:label>
                <flux:input
                    placeholder="header, footer, sidebar..."
                    wire:model="form.position"
                />
                <flux:error name="form.position" />
                <flux:description>{{ __('webms::labels.position_hint') }}</flux:description>
            </flux:field>
            <flux:field>
                <flux:label>{{ __('webms::labels.description') }}</flux:label>
                <flux:textarea
                    rows="2"
                    wire:model="form.description"
                />
            </flux:field>
            <flux:switch
                :label="__('webms::labels.active')"
                wire:model="form.is_active"
            />

            <div class="flex justify-end gap-2 pt-2">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('webms::labels.cancel') }}</flux:button>
                </flux:modal.close>
                @webmsCan('webms.menu.create|webms.menu.update')
                    <flux:button
                        variant="primary"
                        icon="check"
                        wire:click="save"
                    >{{ __('webms::labels.save') }}</flux:button>
                @endwebmsCan
            </div>
        </div>
    </flux:modal>
</div>
