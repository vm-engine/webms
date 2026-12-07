<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Traits;

/**
 * Name form fields by their on-screen label in validation messages.
 */
trait HasFieldLabels
{
    /**
     * @return array<string, string>
     */
    protected function fieldLabels(): array
    {
        $keys = [
            'title' => 'title', 'slug' => 'slug', 'name' => 'name', 'position' => 'position', 'type' => 'type',
            'status' => 'status', 'description' => 'description', 'caption' => 'caption', 'body' => 'body',
            'excerpt' => 'excerpt', 'sort_order' => 'sort_order', 'published_at' => 'publish_date',
            'expires_at' => 'expires_at', 'meta_title' => 'meta_title', 'meta_description' => 'meta_description',
            'items_per_page' => 'items_per_page', 'custom_view' => 'custom_view', 'custom_layout' => 'custom_layout',
            'category_id' => 'category', 'section_id' => 'section',
        ];

        return array_map(fn (string $key): string => (string) __("webms::labels.{$key}"), $keys);
    }
}
