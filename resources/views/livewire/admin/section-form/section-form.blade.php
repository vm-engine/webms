<div x-data="cmsPageSlugForm('{{ $this->title() }}', {{ $sectionId ? 'false' : 'true' }})">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <x-webms::form-layout
        :back="route('webms.admin.section.index')"
        can="webms.article.section.create|webms.article.section.update"
    >
        <x-webms::card :title="__('webms::labels.section_info')">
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
<flux:description>{{ __('webms::labels.slug_hint') }}</flux:description>
<flux:error name="form.slug" />
</flux:field>

                <flux:field x-show="isPrimary()">
<flux:label for="description">{{ __('webms::labels.description') }}</flux:label>
<x-webms::rte
                        name="form.description"
                        :value="$form->description"
                        height="250"
                    />
</flux:field>
                <x-webms::translation-input
                    field="description"
                    type="rte"
                    :label="__('webms::labels.description')"
                    :height="250"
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
                        picker-key="section-og"
                        wire:key="section-fm-og"
                    />
<flux:error name="form.og_image" />
</flux:field>
            </div>

            @include('webms::livewire.admin.partials._robots-fields')
        </x-webms::card>

        <x-slot:sidebar>
            {{-- Publishing --}}
            <x-webms::card :title="__('webms::labels.publishing')">
                <div class="grid gap-4 @md:grid-cols-2">
                    <flux:field>
<flux:label for="status">{{ __('webms::labels.status') }}</flux:label>
<x-ui::adv-select
                            wire:model.live="form.status"
                            :options="[
                                ['value' => 'draft', 'label' => __('webms::labels.status_draft')],
                                ['value' => 'published', 'label' => __('webms::labels.status_published')],
                            ]"
                        />
</flux:field>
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
                            picker-key="section-cover"
                            wire:key="section-fm-cover"
                        />
</flux:field>
                </div>
            </x-webms::card>

            {{-- Display Settings --}}
            <x-webms::card :title="__('webms::labels.display_settings')">
                <div class="space-y-4">
                    <flux:field>
<flux:label for="items_per_page">{{ __('webms::labels.items_per_page') }}</flux:label>
<flux:input id="items_per_page" type="number" min="1" max="100" wire:model="form.items_per_page" />
<flux:error name="form.items_per_page" />
</flux:field>

                    <div class="grid gap-3 @md:grid-cols-2">
                        <flux:switch wire:model="form.show_date" :label="__('webms::labels.show_date')" />
                        <flux:switch wire:model="form.show_author" :label="__('webms::labels.show_author')" />
                        <flux:switch wire:model="form.show_thumbnail" :label="__('webms::labels.show_thumbnail')" />
                        <flux:switch wire:model="form.show_excerpt" :label="__('webms::labels.show_excerpt')" />
                    </div>
                </div>
            </x-webms::card>

            {{-- Access --}}
            @include('webms::livewire.admin.partials._access-panel', [
                'withInherit' => false,
                'withManagers' => true,
                'inheritedValue' => null,
            ])
        </x-slot:sidebar>

        <x-slot:after>
            @include('webms::livewire.admin.partials._custom-rendering-card', [
                'fields' => [
                    [
                        'id' => 'custom_view',
                        'model' => 'form.custom_view',
                        'label' => 'custom_view',
                        'help' => 'custom_view_section_help',
                        'placeholder' => 'home::templates.faq-accordion',
                    ],
                    [
                        'id' => 'custom_layout',
                        'model' => 'form.custom_layout',
                        'label' => 'custom_layout',
                        'help' => 'custom_layout_section_help',
                        'placeholder' => 'home::layouts.my-layout',
                    ],
                    [
                        'id' => 'custom_category_view',
                        'model' => 'form.custom_category_view',
                        'label' => 'custom_category_view',
                        'help' => 'custom_category_view_help',
                        'placeholder' => 'home::templates.my-category',
                    ],
                    [
                        'id' => 'custom_article_view',
                        'model' => 'form.custom_article_view',
                        'label' => 'custom_article_view',
                        'help' => 'custom_article_view_help',
                        'placeholder' => 'home::templates.my-article',
                    ],
                ],
            ])

            {{-- Custom field definitions (dev only) --}}
            @webmsDev
                @include('webms::livewire.admin.partials._field-schema-manager')
                @include('webms::livewire.admin.partials._media-gallery-toggle', ['help' => __('webms::labels.media_gallery_enable_section_help')])
            @endwebmsDev

            {{-- Custom field values --}}
            <x-webms::custom-field-inputs :schema="$form->inputFieldSchema()" />

            {{-- Custom Variables --}}
            <livewire:webms::admin.custom-var-manager
                wire:model="form.customVars"
                :allow-add="$form->customVarAllowAdd"
                wire:key="cvm-section-{{ $sectionId ?? 'new' }}"
            />
        </x-slot:after>
    </x-webms::form-layout>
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
