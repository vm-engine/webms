<div class="mt-6">
    <x-webms::card :title="__('webms::labels.media_galleries')">
        <div class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <flux:text size="sm">{{ __('webms::labels.media_galleries_hint') }}</flux:text>
                <flux:button
                    size="sm"
                    variant="primary"
                    icon="plus"
                    wire:click="create"
                >{{ __('webms::labels.media_gallery_add') }}</flux:button>
            </div>

            @forelse ($this->galleries as $gallery)
                <div
                    class="flex flex-wrap items-center gap-3 rounded-lg border border-zinc-200 p-3 dark:border-zinc-700"
                    wire:key="mg-{{ $gallery->id }}"
                >
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium">{{ $gallery->title }}</p>
                        <p class="text-xs text-zinc-400">
                            {{ __('webms::labels.media_gallery_layout_'.$gallery->layout) }} &bull;
                            {{ $gallery->images_count }} {{ __('webms::labels.media_gallery_images') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-1">
                        <code class="rounded bg-zinc-100 px-2 py-1 text-xs dark:bg-zinc-800">{{ $gallery->tag() }}</code>
                        <x-ui::copy-button
                            :text="$gallery->tag()"
                            :label="__('webms::labels.media_gallery_copy_tag')"
                        />
                    </div>
                    <div class="flex gap-1">
                        <flux:tooltip :content="__('webms::labels.media_gallery_images')">
                            <flux:button
                                size="sm"
                                variant="ghost"
                                square
                                icon="photo"
                                :aria-label="__('webms::labels.media_gallery_images')"
                                wire:click="openImages({{ $gallery->id }})"
                            />
                        </flux:tooltip>
                        <flux:tooltip :content="__('webms::labels.edit')">
                            <flux:button
                                size="sm"
                                variant="ghost"
                                square
                                icon="pencil-square"
                                :aria-label="__('webms::labels.edit')"
                                wire:click="edit({{ $gallery->id }})"
                            />
                        </flux:tooltip>
                        <x-ui::confirm-button
                            method="deleteGallery"
                            :token="$gallery->delete_token"
                            :label="__('webms::labels.delete')"
                            :title="__('webms::labels.delete')"
                            :message="__('webms::labels.media_gallery_delete_confirm')"
                            :confirm-text="__('webms::labels.yes_delete')"
                        />
                    </div>
                </div>
            @empty
                <flux:text class="py-4 text-center">{{ __('webms::labels.media_gallery_empty') }}</flux:text>
            @endforelse

            @if ($this->activeGallery)
                <div
                    class="space-y-4 rounded-lg border border-zinc-200 p-4 dark:border-zinc-700"
                    wire:key="mg-images-{{ $this->activeGallery->id }}"
                >
                    <div class="flex items-center justify-between">
                        <flux:heading>
                            {{ $this->activeGallery->title }}: {{ __('webms::labels.media_gallery_images') }}
                        </flux:heading>
                        <flux:button
                            size="sm"
                            variant="ghost"
                            square
                            icon="x-mark"
                            aria-label="{{ __('webms::labels.close') }}"
                            wire:click="closeImages"
                            tooltip="{{ __('webms::labels.close') }}" />
                    </div>

                    <flux:field>
                        <flux:label>{{ __('webms::labels.media_gallery_add_image') }}</flux:label>
                        <div class="flex items-start gap-2">
                            <div class="flex-1">
                                <livewire:webms::file-field
                                    :record="true"
                                    wire:model="newImageUrl"
                                    accept="image/*"
                                    picker-key="media-gallery-add"
                                    wire:key="mg-fm-add-{{ $this->activeGallery->id }}"
                                />
                            </div>
                            <flux:button
                                variant="primary"
                                square
                                icon="plus"
                                aria-label="{{ __('webms::labels.media_gallery_add_image') }}"
                                wire:click="addImage"
                                tooltip="{{ __('webms::labels.media_gallery_add_image') }}" />
                        </div>
                        <flux:error name="newFileId" />
                        <flux:error name="newImageUrl" />
                    </flux:field>

                    <div
                        class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3"
                        x-data="cmsSortableMediaGalleryImages()"
                    >
                        @forelse ($this->activeGallery->images as $image)
                            <div
                                class="rounded-lg border border-zinc-200 dark:border-zinc-700"
                                data-id="{{ $image->id }}"
                                wire:key="mg-img-{{ $image->id }}"
                            >
                                <div class="relative aspect-video bg-zinc-100 dark:bg-zinc-800">
                                    @if ($image->file)
                                        <img
                                            class="size-full rounded-t-lg object-cover"
                                            src="{{ $image->file->getThumbnailUrl() }}"
                                            alt=""
                                            loading="lazy"
                                        />
                                    @endif
                                    <div class="absolute end-1 top-1 flex items-center gap-1 rounded-md bg-white/90 p-0.5 dark:bg-zinc-900/90">
                                        <span
                                            class="mg-drag-handle flex size-8 cursor-grab items-center justify-center text-zinc-400"
                                            title="Drag to reorder"
                                        ><flux:icon.bars-3 class="size-4" /></span>
                                        <x-ui::confirm-button
                                            method="removeImage"
                                            :token="$image->delete_token"
                                            :label="__('webms::labels.delete')"
                                            :title="__('webms::labels.delete')"
                                            :message="__('webms::labels.media_gallery_image_delete_confirm')"
                                            :confirm-text="__('webms::labels.yes_delete')"
                                        />
                                    </div>
                                </div>
                                <div class="space-y-2 p-2">
                                    @foreach ($this->locales as $locale)
                                        <flux:input
                                            size="sm"
                                            type="text"
                                            placeholder="{{ __('webms::labels.caption') }} ({{ strtoupper($locale) }})"
                                            wire:model="captions.{{ $image->id }}.{{ $locale }}"
                                        />
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <flux:text class="col-span-full py-4 text-center">{{ __('webms::labels.media_gallery_no_images') }}</flux:text>
                        @endforelse
                    </div>

                    @if ($this->activeGallery->images->isNotEmpty())
                        <div class="flex justify-end">
                            <flux:button
                                size="sm"
                                variant="primary"
                                wire:click="saveCaptions"
                            >{{ __('webms::labels.media_gallery_save_captions') }}</flux:button>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </x-webms::card>

    <flux:modal
        name="media-gallery-form"
        class="md:w-[32rem]"
    >
        <div class="space-y-4">
            <flux:heading size="lg">
                {{ $editingId ? __('webms::labels.media_gallery_edit') : __('webms::labels.media_gallery_add') }}
            </flux:heading>

            <flux:field>
                <flux:label for="mg_title">{{ __('webms::labels.title') }} <span class="text-red-500">*</span></flux:label>
                <flux:input
                    id="mg_title"
                    type="text"
                    wire:model.live.debounce.400ms="title"
                />
                <flux:error name="title" />
            </flux:field>
            <flux:field>
                <flux:label for="mg_key">{{ __('webms::labels.media_gallery_key') }} <span class="text-red-500">*</span></flux:label>
                <flux:input
                    class="font-mono"
                    id="mg_key"
                    type="text"
                    wire:model="key"
                />
                <flux:error name="key" />
            </flux:field>
            <flux:field>
                <flux:label for="mg_layout">{{ __('webms::labels.media_gallery_layout') }} <span class="text-red-500">*</span></flux:label>
                <flux:select
                    id="mg_layout"
                    wire:model="layout"
                >
                    <flux:select.option value="slider">{{ __('webms::labels.media_gallery_layout_slider') }}</flux:select.option>
                    <flux:select.option value="grid">{{ __('webms::labels.media_gallery_layout_grid') }}</flux:select.option>
                </flux:select>
                <flux:error name="layout" />
            </flux:field>

            <div class="flex justify-end gap-2 pt-2">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('webms::labels.cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button
                    variant="primary"
                    wire:click="saveGallery"
                >{{ __('webms::labels.save') }}</flux:button>
            </div>
        </div>
    </flux:modal>
</div>

<script nonce="{{ csp_nonce() }}">
    (() => {
        const register = () => {
            Alpine.data('cmsSortableMediaGalleryImages', () => ({
                init() {
                    new Sortable(this.$el, {
                        animation: 150,
                        handle: '.mg-drag-handle',
                        onEnd: () => {
                            const ids = Array.from(this.$el.querySelectorAll(
                                    '[data-id]'))
                                .map(el => parseInt(el.dataset.id));
                            this.$wire.updateOrder(ids);
                        },
                    });
                },
            }));
        };
        document.addEventListener('alpine:init', register);
        if (window.Alpine) {
            register();
        }
    })();
</script>
