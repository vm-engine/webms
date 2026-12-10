<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use VmEngine\WebMS\Concerns\WithDeleteToken;
use VmEngine\WebMS\Database\Factories\CmsAlbumFactory;
use VmEngine\WebMS\Enums\AlbumType;
use VmEngine\WebMS\Enums\CmsVisibility;
use VmEngine\WebMS\Support\CustomFieldContainer;
use VmEngine\WebMS\Support\CustomFieldContent;
use VmEngine\WebMS\Support\TranslatableContent;
use VmEngine\WebMS\Traits\DefinesCustomFields;
use VmEngine\WebMS\Traits\HasCmsAccess;
use VmEngine\WebMS\Traits\HasCustomFields;
use VmEngine\WebMS\Traits\HasRobotsDirectives;
use VmEngine\WebMS\Traits\HasTranslations;
use VmEngine\WebMS\WebMS;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $description
 * @property string|null $cover_image
 * @property AlbumType $type
 * @property string $status
 * @property CmsVisibility $visibility
 * @property int $sort_order
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property array<string, mixed>|null $config
 * @property string|null $custom_view
 * @property string|null $custom_layout
 * @property int|null $created_by
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read Collection<int, CmsAlbumImage> $images
 */
class CmsAlbum extends Model implements CustomFieldContainer, CustomFieldContent, TranslatableContent
{
    use DefinesCustomFields;
    use HasCmsAccess;
    use HasCustomFields;

    /** @use HasFactory<CmsAlbumFactory> */
    use HasFactory;

    use HasRobotsDirectives;
    use HasTranslations;
    use WithDeleteToken;

    protected $table = 'webms_albums';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'cover_image',
        'type',
        'status',
        'visibility',
        'sort_order',
        'meta_title',
        'meta_description',
        'config',
        'custom_view',
        'custom_layout',
        'created_by',
    ];

    protected $casts = [
        'visibility' => CmsVisibility::class,
        'type' => AlbumType::class,
        'sort_order' => 'integer',
        'config' => 'array',
    ];

    protected static function newFactory(): CmsAlbumFactory
    {
        return CmsAlbumFactory::new();
    }

    /**
     * @return list<string>
     */
    public function translatableFields(): array
    {
        return ['title', 'description', 'meta_title', 'meta_description'];
    }

    /**
     * @param  Builder<CmsAlbum>  $builder
     */
    #[Scope]
    protected function active(Builder $builder): void
    {
        $builder->where('status', 'active');
    }

    /**
     * @param  Builder<CmsAlbum>  $builder
     */
    #[Scope]
    protected function normal(Builder $builder): void
    {
        $builder->where('type', AlbumType::Normal->value);
    }

    /**
     * @param  Builder<CmsAlbum>  $builder
     */
    #[Scope]
    protected function banner(Builder $builder): void
    {
        $builder->where('type', AlbumType::Banner->value);
    }

    /**
     * @param  Builder<CmsAlbum>  $builder
     */
    #[Scope]
    protected function search(Builder $builder, string $q): void
    {
        $this->whereLikeWithTranslations($builder, ['title', 'slug', 'description'], $q);
    }

    /**
     * @return HasMany<CmsAlbumImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(CmsAlbumImage::class, 'album_id')->orderBy('sort_order');
    }

    /**
     * @return BelongsTo<Model, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(WebMS::userModel(), 'created_by');
    }

    public function resolveCustomView(): ?string
    {
        return $this->custom_view;
    }

    public function resolveCustomLayout(): ?string
    {
        return $this->custom_layout;
    }

    /** The container whose custom field definitions apply to this item. */
    public function fieldSchemaOwner(): ?CmsAlbum
    {
        return $this;
    }
}
