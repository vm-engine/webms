<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <div class="space-y-6">
        <x-ui::filter-bar
            :placeholder="__('webms::labels.search')"
            :active="$this->hasActiveFilters()"
            :total="$this->tagList->total()"
            search="q"
        >
            <x-slot:actions>
                @webmsCan('webms.tag.create')
                    <flux:modal.trigger name="tag-form">
                        <flux:button
                            variant="primary"
                            icon="plus"
                            wire:click="$dispatch('reset-tag-form')"
                        >{{ __('webms::labels.add') }}</flux:button>
                    </flux:modal.trigger>
                @endwebmsCan
            </x-slot:actions>
        </x-ui::filter-bar>

        <flux:card class="py-2!">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>{{ __('webms::labels.name') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.slug') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.articles') }}</flux:table.column>
                @webmsCan('webms.tag.update|webms.tag.delete')
                <flux:table.column align="end">{{ __('webms::labels.actions') }}</flux:table.column>
                @endwebmsCan
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->tagList as $i => $tag)
                    <flux:table.row :key="'tag-row-'.$tag->id">
                        <flux:table.cell>{{ $tag->name }}</flux:table.cell>
                        <flux:table.cell><code class="text-xs">{{ $tag->slug }}</code></flux:table.cell>
                        <flux:table.cell>{{ $tag->articles_count }}</flux:table.cell>
                        @webmsCan('webms.tag.update|webms.tag.delete')
                        <flux:table.cell>
                            <div class="flex justify-end gap-1 max-sm:gap-3">
                                @webmsCan('webms.tag.update')
                                    <flux:modal.trigger name="tag-form">
                                        <flux:button
                                            size="sm"
                                            variant="ghost"
                                            square
                                            icon="pencil-square"
                                            :aria-label="__('webms::labels.edit')"
                                            wire:click="$dispatch('load-tag', { id: {{ $tag->id }} })"
                                            :tooltip="__('webms::labels.edit')" />
                                    </flux:modal.trigger>
                                @endwebmsCan
                                @webmsCan('webms.tag.delete')
                                    <x-ui::confirm-button
                                        method="delete"
                                        :token="$tag->delete_token"
                                        :label="__('webms::labels.delete')"
                                        :title="__('webms::labels.delete_tag_title')"
                                        :message="__('webms::labels.delete_tag_message', ['name' => $tag->name])"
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
                            colspan="4"
                        >
                            <x-webms::empty-list :title="__('webms::labels.empty_tags')" :filtered="$this->hasActiveFilters()">
                                @webmsCan('webms.tag.create')
                                    <flux:modal.trigger name="tag-form">
                                        <flux:button
                                            variant="primary"
                                            icon="plus"
                                            wire:click="$dispatch('reset-tag-form')"
                                        >{{ __('webms::labels.add_tag') }}</flux:button>
                                    </flux:modal.trigger>
                                @endwebmsCan
                            </x-webms::empty-list>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
        </flux:card>

        <x-webms::list-footer :paginator="$this->tagList" />
    </div>

    <flux:modal
        name="tag-form"
        class="md:w-[28rem]"
    >
        <div class="space-y-4">
            <flux:heading size="lg">{{ $form->tag ? __('webms::labels.edit_tag') : __('webms::labels.add_tag') }}</flux:heading>

            <div
                class="space-y-4"
                x-data="cmsSlugField({{ $form->tag ? 'false' : 'true' }})"
            >
                <flux:field>
                    <flux:label>{{ __('webms::labels.name') }} <span class="text-red-500">*</span></flux:label>
                    <flux:input
                        wire:model.blur="form.name"
                        @input="handleNameInput($event.target.value)"
                    />
                    <flux:error name="form.name" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('webms::labels.slug') }} <span class="text-red-500">*</span></flux:label>
                    <flux:input
                        wire:model.live="form.slug"
                        @input="autoSlug = false"
                    />
                    <flux:error name="form.slug" />
                </flux:field>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('webms::labels.cancel') }}</flux:button>
                </flux:modal.close>
                @webmsCan('webms.tag.create|webms.tag.update')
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

<script nonce="{{ csp_nonce() }}">
    (() => {
        const register = () => {
        Alpine.data('cmsSlugField', (autoSlug) => ({
            autoSlug,
            generateSlug(v) {
                return v.toLowerCase().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(
                    /-+/g, '-').trim();
            },
            handleNameInput(value) {
                if (this.autoSlug) {
                    this.$wire.set('form.slug', this.generateSlug(value));
                }
            },
        }));
        };
    document.addEventListener('alpine:init', register);
    if (window.Alpine) {
        register();
    }
    })();
</script>
