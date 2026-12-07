<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <div class="space-y-6">
        <x-ui::filter-bar
            :placeholder="__('webms::labels.search')"
            :active="$this->hasActiveFilters()"
            :total="$this->albumList->total()"
            search="q"
        >
            <x-ui::filter-field model="filterType" :label="__('webms::labels.type')">
                <x-ui::adv-select wire:model.live="filterType" :options="$this->typeOptions" :placeholder="__('webms::labels.type')" />
            </x-ui::filter-field>
            <x-ui::filter-field model="filterStatus" :label="__('webms::labels.status')">
                <x-ui::adv-select wire:model.live="filterStatus" :options="$this->statusOptions" :placeholder="__('webms::labels.status')" />
            </x-ui::filter-field>

            <x-slot:actions>
                @webmsCan('webms.gallery.album.create|webms.gallery.banner.create')
                    <flux:button
                        variant="primary"
                        icon="plus"
                        :href="route('webms.admin.album.form')"
                        wire:navigate
                    >{{ __('webms::labels.add') }}</flux:button>
                @endwebmsCan
            </x-slot:actions>
        </x-ui::filter-bar>

        <flux:card class="py-2!">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>{{ __('webms::labels.title') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.type') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.images') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.status') }}</flux:table.column>
                <flux:table.column align="end">{{ __('webms::labels.actions') }}</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->albumList as $i => $album)
                    <flux:table.row :key="'album-row-'.$album->id">
                        <flux:table.cell>{{ $album->title }}</flux:table.cell>
                        <flux:table.cell>
                            <x-webms::status-badge :color="$album->type->value === 'banner' ? 'info' : 'gray'">{{ $album->type->label() }}</x-webms::status-badge>
                        </flux:table.cell>
                        <flux:table.cell>{{ $album->images_count }}</flux:table.cell>
                        <flux:table.cell>
                            <x-webms::status-badge :color="$album->status === 'active' ? 'success' : 'gray'">{{ __('webms::labels.status_'.$album->status) }}</x-webms::status-badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex justify-end gap-1 max-sm:gap-3">
                                @if ($this->canManageAction($album, 'update'))
                                    <x-webms::row-link
                                        :label="__('webms::labels.edit')"
                                        :href="route('webms.admin.album.form', ['id' => $album->id])"
                                    />
                                @endif
                                @webmsCan('webms.gallery.image.read|webms.gallery.image.update')
                                    <x-webms::row-link
                                        icon="photo"
                                        :label="__('webms::labels.manage_images')"
                                        :href="route('webms.admin.album.images', ['albumId' => $album->id])"
                                    />
                                @endwebmsCan
                                @if ($this->canManageAction($album, 'delete'))
                                    <x-ui::confirm-button
                                        method="delete"
                                        :token="$album->delete_token"
                                        :label="__('webms::labels.delete')"
                                        :title="__('webms::labels.delete_album_title')"
                                        :message="__('webms::labels.delete_album_message', ['title' => $album->title])"
                                        :confirm-text="__('webms::labels.yes_delete')"
                                    />
                                @endif
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell
                            colspan="5"
                        >
                            <x-webms::empty-list :title="__('webms::labels.empty_albums')" :filtered="$this->hasActiveFilters()">
                                @webmsCan('webms.gallery.album.create|webms.gallery.banner.create')
                                    <flux:button
                                        variant="primary"
                                        icon="plus"
                                        :href="route('webms.admin.album.form')"
                                        wire:navigate
                                    >{{ __('webms::labels.add_album') }}</flux:button>
                                @endwebmsCan
                            </x-webms::empty-list>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <x-webms::list-footer :paginator="$this->albumList" />
        </flux:card>
    </div>

</div>
