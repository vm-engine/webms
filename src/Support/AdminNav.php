<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Support;

/**
 * The admin sidebar: one entry per CMS area, shown only to users holding its
 * ability (any-of syntax, see Abilities::any()).
 */
final class AdminNav
{
    /**
     * @return list<array{label: string, route: string, icon: string, ability: string, active: list<string>}>
     */
    public static function items(): array
    {
        return [
            self::item('page', 'page.index', 'ph-file-text', 'webms.page.read', ['page.*']),
            self::item('builder', 'builder.index', 'ph-layout', 'webms.builder.read', ['builder.*']),
            self::item('section', 'section.index', 'ph-stack', 'webms.article.section.read|webms.article.read', ['section.*', 'category.*', 'article.*']),
            self::item('gallery', 'album.index', 'ph-images', 'webms.gallery.any', ['album.*']),
            self::item('menu', 'menu.index', 'ph-list', 'webms.menu.read', ['menu.*']),
            self::item('download', 'download.index', 'ph-download-simple', 'webms.download.any', ['download.*']),
            self::item('tag', 'tag.index', 'ph-tag', 'webms.tag.read', ['tag.*']),
            self::item('search_term', 'search-term.index', 'ph-magnifying-glass', 'webms.search_term.read', ['search-term.*']),
            self::item('analytics', 'analytics', 'ph-chart-line', 'webms.analytics.read', ['analytics']),
            self::item('settings', 'settings', 'ph-gear', 'webms.settings.read', ['settings']),
        ];
    }

    /**
     * Items the current user may see, with their resolved URL and active state.
     *
     * @return list<array{label: string, url: string, icon: string, active: bool}>
     */
    public static function visible(): array
    {
        $visible = [];

        foreach (self::items() as $item) {
            if (! Abilities::any($item['ability'])) {
                continue;
            }

            $visible[] = [
                'label' => $item['label'],
                'url' => route('webms.admin.'.$item['route']),
                'icon' => 'ph '.$item['icon'],
                'active' => request()->routeIs(...array_map(fn (string $pattern): string => 'webms.admin.'.$pattern, $item['active'])),
            ];
        }

        return $visible;
    }

    /**
     * @param  list<string>  $active
     * @return array{label: string, route: string, icon: string, ability: string, active: list<string>}
     */
    private static function item(string $key, string $route, string $icon, string $ability, array $active): array
    {
        return [
            'label' => (string) __('webms::menu.be.'.$key),
            'route' => $route,
            'icon' => $icon,
            'ability' => $ability,
            'active' => $active,
        ];
    }
}
