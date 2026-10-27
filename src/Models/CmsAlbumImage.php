<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use VmEngine\WebMS\Concerns\WithDeleteToken;
use VmEngine\WebMS\Database\Factories\CmsAlbumImageFactory;
use VmEngine\WebMS\Support\CustomFieldContent;
use VmEngine\WebMS\Support\TranslatableContent;
use VmEngine\WebMS\Traits\HasCustomFields;
use VmEngine\WebMS\Traits\HasTranslations;

/**
 * @property int $id
 * @property int $album_id
 * @property int|null $file_id
 * @property string|null $title
 * @property string|null $caption
 * @property int $sort_order
 * @property array<string, mixed>|null $config
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read CmsAlbum $album
 * @property-read WebmsFile|null $file
 * @property-read string $delete_token
 */
class CmsAlbumImage extends Model implements CustomFieldContent, TranslatableContent
{
    use HasCustomFields;

    /** @use HasFactory<CmsAlbumImageFactory> */
    use HasFactory;

    use HasTranslations;
    use WithDeleteToken;

    protected $table = 'webms_album_images';

    protected $fillable = [
        'album_id',
        'file_id',
        'title',
        'caption',
        'sort_order',
        'config',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'config' => 'array',
    ];

    protected static function newFactory(): CmsAlbumImageFactory
    {
        return CmsAlbumImageFactory::new();
    }

    /**
     * @return list<string>
     */
    public function translatableFields(): array
    {
        return ['title', 'caption'];
    }

    /**
     * @return BelongsTo<CmsAlbum, $this>
     */
    public function album(): BelongsTo
    {
        return $this->belongsTo(CmsAlbum::class, 'album_id');
    }

    /**
     * @return BelongsTo<WebmsFile, $this>
     */
    public function file(): BelongsTo
    {
        return $this->belongsTo(WebmsFile::class, 'file_id');
    }

    /** The container whose custom field definitions apply to this item. */
    public function fieldSchemaOwner(): ?CmsAlbum
    {
        return $this->album;
    }
}
