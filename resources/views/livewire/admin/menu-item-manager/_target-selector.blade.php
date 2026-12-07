{{-- $targetType, $wireModelUrl, $wireModelTargetId --}}
@php
    $pickers = [
        'page' => ['searchPages', 'loadPages'],
        'builder_page' => ['searchBuilderPages', 'loadBuilderPages'],
        'section' => ['searchSections', 'loadSections'],
        'category' => ['searchCategories', 'loadCategories'],
        'article' => ['searchArticles', 'loadArticles'],
        'album' => ['searchAlbums', 'loadAlbums'],
        'album_image' => ['searchAlbumImages', 'loadAlbumImages'],
        'download' => ['searchDownloads', 'loadDownloads'],
    ];
    $textTargets = [
        'album_list' => ['gallery_slug', 'gallery', 'gallery_slug_hint'],
        'download_list' => ['download_slug', 'downloads', 'download_slug_hint'],
        'url' => ['url', 'https://...', null],
    ];
@endphp
@if (isset($textTargets[$targetType]))
    <flux:field>
        <flux:label>{{ __('webms::labels.'.$textTargets[$targetType][0]) }} @if ($targetType === 'url')<span class="text-red-500">*</span>@endif</flux:label>
        <flux:input
            type="text"
            :placeholder="$textTargets[$targetType][1]"
            wire:model="{{ $wireModelUrl }}"
        />
        @if ($textTargets[$targetType][2])
            <flux:description>{{ __('webms::labels.'.$textTargets[$targetType][2]) }}</flux:description>
        @endif
        <flux:error name="{{ $wireModelUrl }}" />
    </flux:field>
@else
    <flux:field>
        <flux:label>{{ __('webms::labels.select_target') }} <span class="text-red-500">*</span></flux:label>
        @if (isset($pickers[$targetType]))
            <x-ui::adv-select
                wire:model="{{ $wireModelTargetId }}"
                :search-method="$pickers[$targetType][0]"
                :load-method="$pickers[$targetType][1]"
            />
        @endif
        <flux:error name="{{ $wireModelTargetId }}" />
    </flux:field>
@endif
