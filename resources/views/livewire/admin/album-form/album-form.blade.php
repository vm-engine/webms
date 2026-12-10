<div x-data="cmsPageSlugForm('{{ $this->title() }}', {{ $albumId ? 'false' : 'true' }})">
    @include('webms::partials.breadcrumbs', ['breadcrumbs' => $this->breadcrumbs])

    <x-webms::form-layout
        :back="route('webms.admin.album.index')"
        :can="$form->type === 'banner' ? 'webms.gallery.banner.create|webms.gallery.banner.update' : 'webms.gallery.album.create|webms.gallery.album.update'"
    >
        <x-webms::card :title="__('webms::labels.album_info')">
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
            </div>

            @include('webms::livewire.admin.partials._robots-fields')
        </x-webms::card>

        <x-slot:sidebar>
            {{-- Publishing --}}
            <x-webms::card :title="__('webms::labels.publishing')">
                <div class="grid gap-4 @md:grid-cols-2">
                    <flux:field>
<flux:label for="type">{{ __('webms::labels.type') }} <span class="text-red-500">*</span></flux:label>
<x-ui::adv-select
                            wire:model.live="form.type"
                            :options="$this->typeOptions"
                        />
</flux:field>
                    <flux:field>
<flux:label for="status">{{ __('webms::labels.status') }} <span class="text-red-500">*</span></flux:label>
<x-ui::adv-select
                            wire:model.live="form.status"
                            :options="[
                                ['value' => 'active', 'label' => __('webms::labels.status_active')],
                                ['value' => 'inactive', 'label' => __('webms::labels.status_inactive')],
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
                            picker-key="album-cover"
                            wire:key="album-fm-cover"
                        />
</flux:field>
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
                        'help' => 'custom_view_album_help',
                        'placeholder' => 'home::templates.my-album',
                    ],
                    [
                        'id' => 'custom_layout',
                        'model' => 'form.custom_layout',
                        'label' => 'custom_layout',
                        'help' => 'custom_layout_album_help',
                        'placeholder' => 'home::layouts.my-layout',
                    ],
                ],
            ])

            {{-- Custom field definitions (dev only) --}}
            @webmsDev
                @include('webms::livewire.admin.partials._field-schema-manager')
            @endwebmsDev

            {{-- Custom field values --}}
            <x-webms::custom-field-inputs :schema="$form->inputFieldSchema()" />

            {{-- Custom Variables --}}
            <livewire:webms::admin.custom-var-manager
                wire:model="form.customVars"
                :allow-add="$form->customVarAllowAdd"
                wire:key="cvm-album-{{ $albumId ?? 'new' }}"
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
