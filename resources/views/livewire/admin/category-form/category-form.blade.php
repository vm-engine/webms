<div x-data="cmsPageSlugForm('{{ $this->title() }}', {{ $categoryId ? 'false' : 'true' }})">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <x-webms::form-layout
        :back="route('webms.admin.category.index', ['sectionId' => $sectionId])"
        can="webms.article.category.create|webms.article.category.update"
    >
        <x-webms::card :title="__('webms::labels.category_info')">
            <div class="space-y-4">
                <x-webms::locale-tabs :values="$form->translations" />
                <flux:text>{{ __('webms::labels.section') }}: <flux:text inline variant="strong">{{ $this->sectionName }}</flux:text></flux:text>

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
<flux:textarea id="description" rows="4" wire:model="form.description" />
<flux:error name="form.description" />
</flux:field>
                <x-webms::translation-input
                    field="description"
                    type="textarea"
                    :label="__('webms::labels.description')"
                    :rows="4"
                    :placeholder="Str::limit($form->description, 120)"
                />


                <flux:switch wire:model="form.inherit_config" :label="__('webms::labels.inherit_config')" :description="__('webms::labels.inherit_config_help')" />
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
                        picker-key="category-og"
                        wire:key="category-fm-og"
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
                            picker-key="category-cover"
                            wire:key="category-fm-cover"
                        />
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
                        'help' => 'custom_view_category_help',
                        'placeholder' => 'home::templates.my-view',
                    ],
                    [
                        'id' => 'custom_layout',
                        'model' => 'form.custom_layout',
                        'label' => 'custom_layout',
                        'help' => 'custom_layout_category_help',
                        'placeholder' => 'home::layouts.my-layout',
                    ],
                    [
                        'id' => 'custom_article_view',
                        'model' => 'form.custom_article_view',
                        'label' => 'custom_article_view',
                        'help' => 'custom_article_view_category_help',
                        'placeholder' => 'home::templates.my-article',
                        'wide' => true,
                    ],
                ],
            ])

            {{-- Custom Variables --}}
            <livewire:webms::admin.custom-var-manager
                wire:model="form.customVars"
                :allow-add="$form->customVarAllowAdd"
                wire:key="cvm-category-{{ $categoryId ?? 'new' }}"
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
