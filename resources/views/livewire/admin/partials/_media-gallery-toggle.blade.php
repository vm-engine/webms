<div class="card mt-6">
    <div class="card-body flex items-start gap-3">
        <x-webms::ui.toggler
            id="media_gallery"
            wire:model="form.mediaGallery"
            :inline="true"
            :checked="$form->mediaGallery"
            activeColor="green"
        />
        <div>
            <span class="text-sm">{{ __('webms::labels.media_gallery_enable') }}</span>
            <p class="form-help">{{ $help }}</p>
        </div>
    </div>
</div>
