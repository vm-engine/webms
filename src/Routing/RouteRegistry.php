<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Routing;

use Illuminate\Support\Facades\Cache;
use VmEngine\WebMS\Models\WebmsRoute;

/**
 * Registry of public paths → handlers, resolved by the catch-all route.
 * Ported from vm-engine/synapps-fallback's FallbackService.
 */
class RouteRegistry
{
    /**
     * Register (or update) the handler for a path.
     *
     * @param  array<string, mixed>  $params  passed to the handler as route parameters
     * @param  'livewire'|'view'|'controller'  $handlerType
     */
    public function register(string $slug, string $handler, array $params = [], string $handlerType = 'livewire'): WebmsRoute
    {
        $route = WebmsRoute::updateOrCreate(
            ['slug' => $slug],
            [
                'handler' => $handler,
                'handler_type' => $handlerType,
                'params' => $params === [] ? null : $params,
                'is_active' => true,
            ]
        );

        $this->clearCache($slug);

        return $route;
    }

    /**
     * Remove a path. Returns whether anything was deleted.
     */
    public function forget(string $slug): bool
    {
        $deleted = WebmsRoute::where('slug', $slug)->delete();

        if ($deleted) {
            $this->clearCache($slug);
        }

        return (bool) $deleted;
    }

    public function exists(string $slug): bool
    {
        return WebmsRoute::where('slug', $slug)->exists();
    }

    /**
     * @param  array<int, array{slug: string, handler: string, params?: array<string, mixed>, handler_type?: 'livewire'|'view'|'controller'}>  $entries
     */
    public function registerMany(array $entries): void
    {
        foreach ($entries as $entry) {
            $this->register(
                slug: $entry['slug'],
                handler: $entry['handler'],
                params: $entry['params'] ?? [],
                handlerType: $entry['handler_type'] ?? 'livewire',
            );
        }
    }

    /**
     * Resolve an active path to its handler (cached for webms.route_cache_ttl seconds).
     *
     * @return array{handler_type: string, handler: string, params: array<string, mixed>}|null
     */
    public function resolve(string $slug): ?array
    {
        $ttl = (int) config('webms.route_cache_ttl', 60);

        return $ttl > 0
            ? Cache::remember($this->cacheKey($slug), $ttl, fn (): ?array => $this->lookup($slug))
            : $this->lookup($slug);
    }

    public function clearCache(string $slug): void
    {
        Cache::forget($this->cacheKey($slug));
    }

    /**
     * Whether locale-prefixed URLs are enabled.
     */
    public function isMultiLanguage(): bool
    {
        return (bool) config('webms.multi_language', false);
    }

    /**
     * Split a leading enabled-locale segment off a path.
     *
     * Returns [locale, slug]; locale is null when multi-language is off or the
     * first segment is not an enabled locale (the whole path is the slug).
     *
     * @return array{0: string|null, 1: string}
     */
    public function splitLocale(string $path): array
    {
        $path = trim($path, '/');

        if (! $this->isMultiLanguage()) {
            return [null, $path];
        }

        [$first, $rest] = array_pad(explode('/', $path, 2), 2, '');

        if (in_array($first, (array) config('webms.locales', []), true)) {
            return [$first, $rest];
        }

        return [null, $path];
    }

    /**
     * Public URL for a path, locale-prefixed when multi-language is on.
     */
    public function url(string $slug, ?string $locale = null): string
    {
        $slug = trim($slug, '/');

        if (! $this->isMultiLanguage()) {
            return url($slug);
        }

        return url(trim(($locale ?? app()->getLocale()).'/'.$slug, '/'));
    }

    /**
     * @return array{handler_type: string, handler: string, params: array<string, mixed>}|null
     */
    private function lookup(string $slug): ?array
    {
        $route = WebmsRoute::where('slug', $slug)->where('is_active', true)->first();

        if ($route === null) {
            return null;
        }

        return [
            'handler_type' => $route->handler_type,
            'handler' => $route->handler,
            'params' => $route->params ?? [],
        ];
    }

    private function cacheKey(string $slug): string
    {
        return 'webms:route:'.$slug;
    }
}
