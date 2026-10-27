<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use VmEngine\WebMS\Concerns\WithDeleteToken;
use VmEngine\WebMS\Database\Factories\CmsMediaGalleryImageFactory;
use VmEngine\WebMS\Support\TranslatableContent;
use VmEngine\WebMS\Traits\HasTranslations;

/**
 * @property int $id
 * @property int $gallery_id
 * @property int|null $file_id
 * @property string|null $caption
 * @property int $sort_order
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read CmsMediaGallery $gallery
 * @property-read WebmsFile|null $file
 */
class CmsMediaGalleryImage extends Model implements TranslatableContent
{
    /** @use HasFactory<CmsMediaGalleryImageFactory> */
    use HasFactory;

    use HasTranslations;
    use WithDeleteToken;

    protected $table = 'webms_media_gallery_images';

    protected $fillable = ['gallery_id', 'file_id', 'caption', 'sort_order'];

    protected $casts = ['sort_order' => 'integer'];

    protected static function newFactory(): CmsMediaGalleryImageFactory
    {
        return CmsMediaGalleryImageFactory::new();
    }

    /**
     * @return list<string>
     */
    public function translatableFields(): array
    {
        return ['caption'];
    }

    /**
     * @return BelongsTo<CmsMediaGallery, $this>
     */
    public function gallery(): BelongsTo
    {
        return $this->belongsTo(CmsMediaGallery::class, 'gallery_id');
    }

    /**
     * @return BelongsTo<WebmsFile, $this>
     */
    public function file(): BelongsTo
    {
        return $this->belongsTo(WebmsFile::class, 'file_id');
    }
}
