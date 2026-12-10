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
use VmEngine\WebMS\Database\Factories\CmsPageFactory;
use VmEngine\WebMS\Enums\CmsVisibility;
use VmEngine\WebMS\Support\CustomFieldContainer;
use VmEngine\WebMS\Support\CustomFieldContent;
use VmEngine\WebMS\Support\TranslatableContent;
use VmEngine\WebMS\Traits\DefinesCustomFields;
use VmEngine\WebMS\Traits\HasCmsAccess;
use VmEngine\WebMS\Traits\HasCustomFields;
use VmEngine\WebMS\Traits\HasMediaGalleries;
use VmEngine\WebMS\Traits\HasRobotsDirectives;
use VmEngine\WebMS\Traits\HasTranslations;
use VmEngine\WebMS\WebMS;

/**
 * @property int $id
 * @property int|null $parent_id
 * @property string $title
 * @property string $slug
 * @property string $full_slug
 * @property string|null $body
 * @property string|null $excerpt
 * @property string|null $cover_image
 * @property string $status
 * @property CmsVisibility $visibility
 * @property Carbon|null $published_at
 * @property int $sort_order
 * @property array<string, mixed>|null $config
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property string|null $og_image
 * @property string|null $custom_view
 * @property string|null $custom_layout
 * @property int|null $created_by
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read CmsPage|null $parent
 * @property-read Collection<int, CmsPage> $children
 */
class CmsPage extends Model implements CustomFieldContainer, CustomFieldContent, TranslatableContent
{
    use DefinesCustomFields;
    use HasCmsAccess;
    use HasCustomFields;

    /** @use HasFactory<CmsPageFactory> */
    use HasFactory;

    use HasMediaGalleries;
    use HasRobotsDirectives;
    use HasTranslations;
    use WithDeleteToken;

    protected $table = 'webms_pages';

    protected $fillable = [
        'parent_id',
        'title',
        'slug',
        'full_slug',
        'body',
        'excerpt',
        'cover_image',
        'status',
        'visibility',
        'published_at',
        'sort_order',
        'config',
        'meta_title',
        'meta_description',
        'og_image',
        'custom_view',
        'custom_layout',
        'created_by',
    ];

    protected $casts = [
        'visibility' => CmsVisibility::class,
        'published_at' => 'datetime',
        'config' => 'array',
        'sort_order' => 'integer',
    ];

    /** Allowed `config.children_display` values. */
    public const CHILDREN_DISPLAYS = ['none', 'cards', 'one_page'];

    protected static function newFactory(): CmsPageFactory
    {
        return CmsPageFactory::new();
    }

    /**
     * @return list<string>
     */
    public function translatableFields(): array
    {
        return ['title', 'excerpt', 'body', 'meta_title', 'meta_description'];
    }

    /**
     * @return list<string>
     */
    public function translatableHtmlFields(): array
    {
        return ['body'];
    }

    /**
     * @param  Builder<CmsPage>  $builder
     */
    #[Scope]
    protected function published(Builder $builder): void
    {
        $builder->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    /**
     * @param  Builder<CmsPage>  $builder
     */
    #[Scope]
    protected function search(Builder $builder, string $q): void
    {
        $this->whereLikeWithTranslations($builder, ['title', 'slug', 'excerpt'], $q);
    }

    /**
     * @param  Builder<CmsPage>  $builder
     */
    #[Scope]
    protected function roots(Builder $builder): void
    {
        $builder->whereNull('parent_id');
    }

    /**
     * @return BelongsTo<CmsPage, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(CmsPage::class, 'parent_id');
    }

    /**
     * @return HasMany<CmsPage, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(CmsPage::class, 'parent_id')->orderBy('sort_order');
    }

    /**
     * @return BelongsTo<Model, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(WebMS::userModel(), 'created_by');
    }

    public function getDepth(): int
    {
        $depth = 0;
        $page = $this;
        while ($page->parent_id !== null) {
            $depth++;
            $page = $page->parent;
        }

        return $depth;
    }

    /** How children render below the body; falls back to the legacy `show_children` flag. */
    public function childrenDisplay(): string
    {
        $config = $this->config ?? [];
        $display = $config['children_display'] ?? (($config['show_children'] ?? false) ? 'cards' : 'none');

        return in_array($display, self::CHILDREN_DISPLAYS, true) ? $display : 'none';
    }

    /** Whether `/sitemap.xml` lists this page; on unless the page opts out. */
    public function showInSitemap(): bool
    {
        return (bool) (($this->config ?? [])['show_in_sitemap'] ?? true);
    }

    /** Devs always may; others only while a dev has not locked this page (`allow_child_create`). */
    public function acceptsChildrenFromCurrentUser(): bool
    {
        return WebMS::isDev() || ($this->config['allow_child_create'] ?? true) !== false;
    }

    /** Fragment id for this page's section when its parent renders children as one page. */
    public function childAnchor(): string
    {
        return 'webms-child-'.$this->slug;
    }

    public function resolveCustomView(): ?string
    {
        return $this->custom_view
            ?: optional($this->parent)->resolveCustomView();
    }

    public function resolveCustomLayout(): ?string
    {
        return $this->custom_layout
            ?: optional($this->parent)->resolveCustomLayout();
    }

    public function computeFullSlug(): string
    {
        if ($this->parent_id === null) {
            return $this->slug;
        }

        $parent = CmsPage::find($this->parent_id);
        if ($parent === null) {
            return $this->slug;
        }

        return $parent->full_slug.'/'.$this->slug;
    }

    /** The container whose custom field definitions apply to this item. */
    public function fieldSchemaOwner(): ?CmsPage
    {
        $page = $this;
        while ($page->parent_id !== null && $page->parent !== null) {
            $page = $page->parent;
        }

        return $page;
    }
}
