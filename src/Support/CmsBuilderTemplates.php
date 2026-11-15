<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Support;

/**
 * Page builder templates: the package defaults plus whatever
 * `config('webms.builder.templates')` declares. An entry with the same key
 * replaces the package one; entries with a missing view or no regions are ignored.
 *
 * @phpstan-type Template array{name: string, view: string, regions: array<string, string>}
 */
final class CmsBuilderTemplates
{
    public const DEFAULT = 'full';

    /** @var array<string, Template> */
    private const PACKAGE = [
        'full' => [
            'name' => 'webms::builder.template_full',
            'view' => 'webms::builder.templates.full',
            'regions' => ['hero' => 'webms::builder.region_hero', 'main' => 'webms::builder.region_main'],
        ],
        'sidebar-right' => [
            'name' => 'webms::builder.template_sidebar_right',
            'view' => 'webms::builder.templates.sidebar-right',
            'regions' => [
                'hero' => 'webms::builder.region_hero',
                'main' => 'webms::builder.region_main',
                'sidebar' => 'webms::builder.region_sidebar',
                'footer-top' => 'webms::builder.region_footer_top',
            ],
        ],
    ];

    /**
     * @return array<string, Template>
     */
    public function all(): array
    {
        $declared = config('webms.builder.templates', []);

        return $this->merge(is_array($declared) ? $declared : []);
    }

    /**
     * @param  array<mixed>  $declared
     * @return array<string, Template>
     */
    public function merge(array $declared): array
    {
        $templates = self::PACKAGE;

        foreach ($declared as $key => $template) {
            if (! is_string($key) || ! is_array($template) || ! $this->isValid($template)) {
                continue;
            }

            /** @var array<string, mixed> $regions */
            $regions = $template['regions'];
            $templates[$key] = [
                'name' => is_string($template['name'] ?? null) ? $template['name'] : $key,
                'view' => (string) $template['view'],
                'regions' => array_map(fn (mixed $label): string => is_scalar($label) ? (string) $label : '', $regions),
            ];
        }

        return $templates;
    }

    /**
     * @return Template
     */
    public function find(string $key): array
    {
        $templates = $this->all();

        return $templates[$key] ?? $templates[self::DEFAULT];
    }

    /**
     * @param  array<mixed>  $template
     */
    private function isValid(array $template): bool
    {
        return is_string($template['view'] ?? null)
            && view()->exists($template['view'])
            && is_array($template['regions'] ?? null)
            && $template['regions'] !== [];
    }
}
