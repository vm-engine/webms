<div x-data="cmsPageSlugForm('{{ $this->title() }}', {{ $pageId ? 'false' : 'true' }})">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <x-webms::form-layout
        :back="route('webms.admin.page.index')"
        can="webms.page.create|webms.page.update"
    >
        {{-- Main Content --}}
        <x-webms::card :title="__('webms::labels.page_content')">
            <div class="space-y-4">
                <x-webms::locale-tabs :values="$form->translations" />
                <flux:field x-show="isPrimary()">
<flux:label for="title">{{ __('webms::labels.title') }} <span class="text-red-500">*</span></flux:label>
<flux:input id="title" type="text" wire:model.blur="form.title" @blur="handleTitleBlur($event.target.value)" />
<flux:error name="form.title" />
</flux:field>
                <x-webms::translation-input
                    field="title"
                    :label="__('webms::labels.title')"
                    :placeholder="$form->title"
                />

                <flux:field>
<flux:label for="slug">{{ __('webms::labels.slug') }} <span class="text-red-500">*</span></flux:label>
<flux:input.group>
<flux:input id="slug" type="text" @input="autoSlug = false" wire:model.live="form.slug" />
<flux:button type="button" icon="sparkles" @click="fillSlugFromTitle()" aria-label="{{ __('webms::labels.fill_from_title') }}" tooltip="{{ __('webms::labels.fill_from_title') }}" />
</flux:input.group>
<flux:error name="form.slug" />
<flux:description>{{ __('webms::labels.slug_hint') }}</flux:description>
</flux:field>

                <flux:field>
<flux:label for="parent_id">{{ __('webms::labels.parent_page') }}</flux:label>
<x-ui::adv-select
                        wire:model.live="form.parent_id"
                        :options="$this->parentOptions"
                        :disabled="$parentLocked"
                    />
@if ($parentLocked)
                        <flux:description>{{ __('webms::labels.parent_locked') }}</flux:description>
                    @endif
</flux:field>

                <flux:field x-show="isPrimary()">
<flux:label for="excerpt">{{ __('webms::labels.excerpt') }}</flux:label>
<flux:textarea id="excerpt" rows="3" wire:model="form.excerpt" />
<flux:error name="form.excerpt" />
</flux:field>
                <x-webms::translation-input
                    field="excerpt"
                    type="textarea"
                    :label="__('webms::labels.excerpt')"
                    :placeholder="Str::limit($form->excerpt, 120)"
                />

                <flux:field x-show="isPrimary()">
<flux:label for="body">{{ __('webms::labels.body') }}</flux:label>
<x-webms::rte
                        name="form.body"
                        :value="$form->body"
                        height="400"
                    />
<flux:error name="form.body" />
</flux:field>
                <x-webms::translation-input
                    field="body"
                    type="rte"
                    :label="__('webms::labels.body')"
                    :height="400"
                    :values="$form->translations"
                />
            </div>
        </x-webms::card>

        {{-- SEO --}}
        <x-webms::card
            :title="__('webms::labels.seo')"
            collapsible
            collapsed
        >
            <div class="space-y-4">
                <x-webms::locale-tabs :values="$form->translations" />
                <flux:field x-show="isPrimary()">
<flux:label for="meta_title">{{ __('webms::labels.meta_title') }}</flux:label>
<flux:input id="meta_title" type="text" wire:model="form.meta_title" />
<flux:error name="form.meta_title" />
</flux:field>
                <x-webms::translation-input
                    field="meta_title"
                    :label="__('webms::labels.meta_title')"
                    :placeholder="$form->meta_title"
                />
                <flux:field x-show="isPrimary()">
<flux:label for="meta_description">{{ __('webms::labels.meta_description') }}</flux:label>
<flux:textarea id="meta_description" rows="3" wire:model="form.meta_description" />
<flux:error name="form.meta_description" />
</flux:field>
                <x-webms::translation-input
                    field="meta_description"
                    type="textarea"
                    :label="__('webms::labels.meta_description')"
                    :placeholder="Str::limit($form->meta_description, 120)"
                />
                <flux:field>
<flux:label>{{ __('webms::labels.og_image') }}</flux:label>
<livewire:webms::file-field
                        wire:model="form.og_image"
                        accept="image/*"
                        picker-key="page-og"
                        wire:key="page-fm-og"
                    />
<flux:error name="form.og_image" />
</flux:field>
            </div>
        </x-webms::card>

        <x-slot:sidebar>
            {{-- Publishing --}}
            <x-webms::card :title="__('webms::labels.publishing')">
                <div class="grid gap-4 @md:grid-cols-2">
                    <flux:field>
<flux:label for="status">{{ __('webms::labels.status') }} <span class="text-red-500">*</span></flux:label>
<x-ui::adv-select
                            wire:model.live="form.status"
                            :options="[
                                ['value' => 'draft', 'label' => 'Draft'],
                                ['value' => 'published', 'label' => 'Published'],
                                ['value' => 'scheduled', 'label' => 'Scheduled'],
                            ]"
                        />
</flux:field>
                    @if ($form->status === 'scheduled')
                        <flux:field>
<flux:label for="published_at">{{ __('webms::labels.publish_date') }}</flux:label>
<x-ui::datepicker
                                id="published_at"
                                wire:model="form.published_at"
                                :options="['enableTime' => true, 'time_24hr' => true, 'dateFormat' => 'Y-m-d H:i']"
                            />
<flux:error name="form.published_at" />
</flux:field>
                    @endif
                    <flux:field>
<flux:label for="sort_order">{{ __('webms::labels.sort_order') }}</flux:label>
<flux:input id="sort_order" type="number" min="0" wire:model="form.sort_order" />
<flux:error name="form.sort_order" />
</flux:field>
                    <flux:field>
<flux:label>{{ __('webms::labels.cover_image') }}</flux:label>
<livewire:webms::file-field
                            wire:model="form.cover_image"
                            accept="image/*"
                            picker-key="page-cover"
                            wire:key="page-fm-cover"
                        />
</flux:field>
                </div>
            </x-webms::card>

            {{-- Access --}}
            @include('webms::livewire.admin.partials._access-panel', [
                'withInherit' => $this->form->parent_id !== null,
                'withManagers' => true,
                'inheritedValue' => $this->inheritedVisibility,
            ])

            {{-- Page Settings --}}
            <x-webms::card :title="__('webms::labels.page_settings')">
                <div class="space-y-3">
                    <flux:switch wire:model="form.show_title" :label="__('webms::labels.show_title')" />
                    <flux:switch wire:model="form.show_breadcrumb" :label="__('webms::labels.show_breadcrumb')" />
                    <flux:switch wire:model="form.show_excerpt" :label="__('webms::labels.show_excerpt')" />
                    <flux:switch wire:model="form.show_in_sitemap" :label="__('webms::labels.show_in_sitemap')" />
                    <flux:switch wire:model="form.show_submenu" :label="__('webms::labels.show_submenu')" />
                    <flux:field>
<flux:label for="children_display">{{ __('webms::labels.children_display') }}</flux:label>
<x-ui::adv-select
                            wire:model="form.children_display"
                            :options="$this->childrenDisplayOptions"
                        />
<flux:error name="form.children_display" />
</flux:field>
                </div>
            </x-webms::card>
        </x-slot:sidebar>

        <x-slot:after>
            @include('webms::livewire.admin.partials._custom-rendering-card', [
                'fields' => [
                    [
                        'id' => 'custom_view',
                        'model' => 'form.custom_view',
                        'label' => 'custom_view',
                        'help' => 'custom_view_page_help',
                        'placeholder' => 'home::templates.inner-page',
                    ],
                    [
                        'id' => 'custom_layout',
                        'model' => 'form.custom_layout',
                        'label' => 'custom_layout',
                        'help' => 'custom_layout_page_help',
                        'placeholder' => 'home::layouts.my-layout',
                    ],
                ],
            ])

            {{-- Custom field definitions (dev only) --}}
            @webmsDev
                <flux:card>
<flux:switch wire:model="form.allow_child_create" :label="__('webms::labels.allow_child_create')" :description="__('webms::labels.allow_child_create_help')" />
</flux:card>
                @if ($form->parent_id === null)
                    @include('webms::livewire.admin.partials._field-schema-manager')
                    @include('webms::livewire.admin.partials._media-gallery-toggle', ['help' => __('webms::labels.media_gallery_enable_page_help')])
                @endif
            @endwebmsDev

            {{-- Custom field values --}}
            <x-webms::custom-field-inputs :schema="$form->inputFieldSchema()" />

            {{-- Custom Variables --}}
            <livewire:webms::admin.custom-var-manager
                wire:model="form.customVars"
                :allow-add="$form->customVarAllowAdd"
                wire:key="cvm-page-{{ $pageId ?? 'new' }}"
            />
        </x-slot:after>
    </x-webms::form-layout>

    @if ($this->mediaGalleriesAvailable)
        <div class="mb-20">
            @if ($pageId)
                <livewire:webms::admin.media-gallery-manager
                    :owner="$form->page"
                    wire:key="mgm-page-{{ $pageId }}"
                />
            @else
                <flux:text class="mt-6" size="sm">{{ __('webms::labels.media_galleries_save_first') }}</flux:text>
            @endif
        </div>
    @endif
</div>

<script nonce="{{ csp_nonce() }}">
    (() => {
        const register = () => {
            Alpine.data('cmsPageSlugForm', (pageName, autoSlug) => ({
                pageName,
                autoSlug,
                generateSlug(v) {
                    return v.toLowerCase().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-')
                        .replace(
                            /-+/g, '-').trim();
                },
                handleTitleBlur(value) {
                    if (!this.$wire.form.slug) {
                        this.$wire.set('form.slug', this.generateSlug(value));
                    }
                    if (!this.$wire.form.meta_title) {
                        this.$wire.set('form.meta_title', value);
                    }
                },
                fillSlugFromTitle() {
                    this.$wire.set('form.slug', this.generateSlug(this.$wire.form.title));
                    this.autoSlug = false;
                },
            }));
        };
        document.addEventListener('alpine:init', register);
        if (window.Alpine) {
            register();
        }
    })();
</script>
