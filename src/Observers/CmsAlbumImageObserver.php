<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Observers;

use VmEngine\WebMS\Models\CmsAlbumImage;
use VmEngine\WebMS\Services\CmsGalleryService;
use VmEngine\WebMS\Services\CmsSearchIndexer;

class CmsAlbumImageObserver
{
    public function __construct(
        private readonly CmsGalleryService $gallery,
        private readonly CmsSearchIndexer $search,
    ) {}

    public function created(CmsAlbumImage $image): void
    {
        $this->gallery->applyAutoCoverOnImageCreate($image);
        $this->search->indexItem($image);
    }

    public function updated(CmsAlbumImage $image): void
    {
        $this->search->indexItem($image);
    }

    public function deleted(CmsAlbumImage $image): void
    {
        $this->gallery->recomputeCoverOnImageDelete($image);
        $this->search->forgetItem($image);
    }
}
