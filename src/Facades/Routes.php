<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Facades;

use Illuminate\Support\Facades\Facade;
use VmEngine\WebMS\Models\WebmsRoute;
use VmEngine\WebMS\Routing\RouteRegistry;

/**
 * @method static WebmsRoute register(string $slug, string $handler, array<string, mixed> $params = [], string $handlerType = 'livewire')
 * @method static bool forget(string $slug)
 * @method static bool exists(string $slug)
 * @method static void registerMany(array<int, array<string, mixed>> $entries)
 * @method static array{handler_type: string, handler: string, params: array<string, mixed>}|null resolve(string $slug)
 * @method static void clearCache(string $slug)
 * @method static bool isMultiLanguage()
 * @method static array{0: string|null, 1: string} splitLocale(string $path)
 * @method static string url(string $slug, ?string $locale = null)
 *
 * @see RouteRegistry
 */
class Routes extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return RouteRegistry::class;
    }
}
