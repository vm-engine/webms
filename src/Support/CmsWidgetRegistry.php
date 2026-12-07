<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Support;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Throwable;

/**
 * Widgets the page builder can place. Each definition maps a type key to a Blade
 * component tag and a prop schema that drives the settings form and sanitizing.
 * The widgets' template/card/with/bare/wrapper-class props are deliberately not
 * exposed: builder styling goes through the class palette wrapper instead.
 *
 * @phpstan-type PropSchema array{type: string, label: string, default: mixed, options?: array<string, string>, source?: string, required?: bool, multiple?: bool}
 * @phpstan-type WidgetDefinition array{label: string, icon: string, component: string, props: array<string, PropSchema>}
 */
final class CmsWidgetRegistry
{
    private const SORTS = [
        'latest' => 'webms::builder.sort_latest',
        'oldest' => 'webms::builder.sort_oldest',
        'featured' => 'webms::builder.sort_featured',
        'az' => 'webms::builder.sort_az',
        'za' => 'webms::builder.sort_za',
    ];

    private const LAYOUTS = ['grid' => 'webms::builder.layout_grid', 'list' => 'webms::builder.layout_list'];

    /** @var array<string, WidgetDefinition> */
    private array $widgets = [];

    public function __construct()
    {
        $this->registerDefaults();
    }

    /**
     * @param  WidgetDefinition  $definition
     */
    public function register(string $type, array $definition): void
    {
        $this->widgets[$type] = $definition;
    }

    /**
     * @return array<string, WidgetDefinition>
     */
    public function all(): array
    {
        return $this->widgets;
    }

    public function has(string $type): bool
    {
        return isset($this->widgets[$type]);
    }

    /**
     * @return WidgetDefinition
     */
    public function get(string $type): array
    {
        return $this->widgets[$type] ?? throw new InvalidArgumentException("Unknown builder widget [{$type}].");
    }

    /**
     * Keep only schema props, cast to their type, falling back to the default.
     *
     * @param  array<string, mixed>  $props
     * @return array<string, mixed>
     */
    public function sanitizeProps(string $type, array $props): array
    {
        $clean = [];

        foreach ($this->get($type)['props'] as $key => $schema) {
            $value = $props[$key] ?? $schema['default'];

            $clean[$key] = match ($schema['type']) {
                'int' => max(0, (int) (is_scalar($value) ? $value : 0)),
                'bool' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
                'select' => is_scalar($value) && array_key_exists((string) $value, $schema['options'] ?? []) ? (string) $value : $schema['default'],
                // A multi-pick arrives as a list; widgets take it comma separated.
                default => is_array($value)
                    ? implode(',', array_filter($value, is_string(...)))
                    : Str::limit(trim(is_scalar($value) ? (string) $value : ''), 1000, ''),
            };
        }

        return $clean;
    }

    /**
     * @param  array<string, mixed>  $props
     */
    public function render(string $type, array $props): string
    {
        $props = $this->sanitizeProps($type, $props);
        // Keys come from the schema, never from user input, so they are safe inside the tag.
        $bindings = collect(array_keys($props))
            ->map(fn (string $key): string => ':'.Str::kebab($key).'="$props[\''.$key.'\']"')
            ->implode(' ');

        return Blade::render('<x-'.$this->get($type)['component'].' '.$bindings.' />', ['props' => $props]);
    }

    /**
     * Render for display; a failing widget is logged and skipped instead of breaking the page.
     *
     * @param  array<string, mixed>  $props
     */
    public function renderSafely(string $type, array $props): ?string
    {
        try {
            return $this->render($type, $props);
        } catch (Throwable $e) {
            Log::warning('CMS page builder widget failed to render', ['type' => $type, 'error' => $e->getMessage()]);

            return null;
        }
    }

    private function registerDefaults(): void
    {
        $bool = fn (string $label, bool $default = true): array => ['type' => 'bool', 'label' => $label, 'default' => $default];
        $int = fn (string $label, int $default): array => ['type' => 'int', 'label' => $label, 'default' => $default];
        $source = fn (string $label, string $source): array => ['type' => 'source', 'label' => $label, 'default' => '', 'source' => $source, 'required' => true];
        $sort = ['type' => 'select', 'label' => 'webms::builder.prop_sort', 'default' => 'latest', 'options' => self::SORTS];
        $layout = ['type' => 'select', 'label' => 'webms::builder.prop_layout', 'default' => 'grid', 'options' => self::LAYOUTS];

        $this->register('page', [
            'label' => 'webms::builder.widget_page',
            'icon' => 'document-text',
            'component' => 'webms::widget.page',
            'props' => [
                'slug' => $source('webms::builder.prop_page', 'pages'),
                'showTitle' => $bool('webms::builder.prop_show_page_title'),
                'showCover' => $bool('webms::builder.prop_show_cover'),
            ],
        ]);

        $this->register('page-children', [
            'label' => 'webms::builder.widget_page_children',
            'icon' => 'share',
            'component' => 'webms::widget.page-children',
            'props' => [
                'slug' => $source('webms::builder.prop_page', 'pages'),
                'layout' => $layout,
                'limit' => $int('webms::builder.prop_limit', 12),
                'showTitle' => $bool('webms::builder.prop_show_page_title'),
                'showCover' => $bool('webms::builder.prop_show_cover'),
                'showExcerpt' => $bool('webms::builder.prop_show_excerpt'),
                'recursive' => $bool('webms::builder.prop_recursive', false),
            ],
        ]);

        $this->register('articles', [
            'label' => 'webms::builder.widget_articles',
            'icon' => 'newspaper',
            'component' => 'webms::widget.articles',
            'props' => [
                'limit' => $int('webms::builder.prop_limit', 6),
                'sort' => $sort,
                'layout' => $layout,
                'showSection' => $bool('webms::builder.prop_show_section'),
                'showExcerpt' => $bool('webms::builder.prop_show_excerpt'),
                'showCover' => $bool('webms::builder.prop_show_cover'),
                'showDate' => $bool('webms::builder.prop_show_date'),
                'showFeaturedBadge' => $bool('webms::builder.prop_show_featured_badge'),
            ],
        ]);

        $this->register('section-articles', [
            'label' => 'webms::builder.widget_section_articles',
            'icon' => 'square-3-stack-3d',
            'component' => 'webms::widget.section-articles',
            'props' => [
                'section' => $source('webms::builder.prop_section', 'sections'),
                'limit' => $int('webms::builder.prop_limit', 6),
                'sort' => $sort,
                'layout' => $layout,
                'showCategory' => $bool('webms::builder.prop_show_category'),
                'showExcerpt' => $bool('webms::builder.prop_show_excerpt'),
                'showCover' => $bool('webms::builder.prop_show_cover'),
                'showDate' => $bool('webms::builder.prop_show_date'),
            ],
        ]);

        $this->register('category-articles', [
            'label' => 'webms::builder.widget_category_articles',
            'icon' => 'folder',
            'component' => 'webms::widget.category-articles',
            'props' => [
                'section' => $source('webms::builder.prop_section', 'sections'),
                'category' => $source('webms::builder.prop_category', 'categories'),
                'limit' => $int('webms::builder.prop_limit', 6),
                'sort' => $sort,
                'layout' => $layout,
                'showExcerpt' => $bool('webms::builder.prop_show_excerpt'),
                'showCover' => $bool('webms::builder.prop_show_cover'),
                'showDate' => $bool('webms::builder.prop_show_date'),
            ],
        ]);

        $this->register('tag-articles', [
            'label' => 'webms::builder.widget_tag_articles',
            'icon' => 'tag',
            'component' => 'webms::widget.tag-articles',
            'props' => [
                'tags' => [...$source('webms::builder.prop_tags', 'tags'), 'multiple' => true],
                'match' => ['type' => 'select', 'label' => 'webms::builder.prop_match', 'default' => 'any', 'options' => ['any' => 'webms::builder.match_any', 'all' => 'webms::builder.match_all']],
                'limit' => $int('webms::builder.prop_limit', 6),
                'sort' => $sort,
                'layout' => $layout,
                'showSection' => $bool('webms::builder.prop_show_section'),
                'showExcerpt' => $bool('webms::builder.prop_show_excerpt'),
                'showCover' => $bool('webms::builder.prop_show_cover'),
                'showDate' => $bool('webms::builder.prop_show_date'),
            ],
        ]);

        $this->register('banner-slider', [
            'label' => 'webms::builder.widget_banner_slider',
            'icon' => 'presentation-chart-bar',
            'component' => 'webms::widget.banner-slider',
            'props' => [
                'album' => $source('webms::builder.prop_banner', 'banners'),
                'autoplay' => $bool('webms::builder.prop_autoplay'),
                'interval' => $int('webms::builder.prop_interval', 5000),
                'showCaption' => $bool('webms::builder.prop_show_caption'),
                'showControls' => $bool('webms::builder.prop_show_controls'),
                'showIndicators' => $bool('webms::builder.prop_show_indicators'),
                // A select, not free text: the value lands in an inline style.
                'height' => ['type' => 'select', 'label' => 'webms::builder.prop_height', 'default' => '480px', 'options' => ['320px' => '320px', '480px' => '480px', '640px' => '640px', '100vh' => 'webms::builder.height_screen']],
            ],
        ]);

        $this->register('gallery', [
            'label' => 'webms::builder.widget_gallery',
            'icon' => 'photo',
            'component' => 'webms::widget.gallery',
            'props' => [
                'album' => $source('webms::builder.prop_album', 'albums'),
                'limit' => $int('webms::builder.prop_limit', 0),
                'showAlbumTitle' => $bool('webms::builder.prop_show_album_title'),
                'showTitle' => $bool('webms::builder.prop_show_image_titles'),
                'showCaption' => $bool('webms::builder.prop_show_caption'),
            ],
        ]);
    }
}
