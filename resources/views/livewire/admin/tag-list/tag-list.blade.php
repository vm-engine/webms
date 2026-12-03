<div x-data="{ pageName: '{{ $this->title() }}' }">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <flux:card class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <flux:heading size="lg">{{ __('webms::labels.tag_list') }}</flux:heading>
            <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                <flux:input
                    class="sm:w-64"
                    icon="magnifying-glass"
                    clearable
                    :placeholder="__('webms::labels.search')"
                    wire:model.live.debounce="q"
                />
                @webmsCan('webms.tag.create')
                    <flux:modal.trigger name="tag-form">
                        <flux:button
                            variant="primary"
                            icon="plus"
                            wire:click="$dispatch('reset-tag-form')"
                        >{{ __('webms::labels.add') }}</flux:button>
                    </flux:modal.trigger>
                @endwebmsCan
            </div>
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>No.</flux:table.column>
                <flux:table.column>{{ __('webms::labels.name') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.slug') }}</flux:table.column>
                <flux:table.column>{{ __('webms::labels.articles') }}</flux:table.column>
                <flux:table.column align="end">{{ __('webms::labels.actions') }}</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($this->tagList as $i => $tag)
                    <flux:table.row :key="'tag-row-'.$tag->id">
                        <flux:table.cell>{{ $this->tagList->firstItem() + $i }}</flux:table.cell>
                        <flux:table.cell>{{ $tag->name }}</flux:table.cell>
                        <flux:table.cell><code class="text-xs">{{ $tag->slug }}</code></flux:table.cell>
                        <flux:table.cell>{{ $tag->articles_count }}</flux:table.cell>
                        <flux:table.cell>
                            <div class="flex justify-end gap-1">
                                @webmsCan('webms.tag.update')
                                    <flux:modal.trigger name="tag-form">
                                        <flux:button
                                            size="sm"
                                            variant="ghost"
                                            square
                                            icon="pencil-square"
                                            :aria-label="__('webms::labels.edit')"
                                            wire:click="$dispatch('load-tag', { id: {{ $tag->id }} })"
                                        />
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
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell
                            class="py-8 text-center text-zinc-400"
                            colspan="5"
                        >{{ __('webms::labels.no_data') }}</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <flux:pagination :paginator="$this->tagList" />
    </flux:card>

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
