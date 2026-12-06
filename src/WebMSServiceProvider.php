<?php

declare(strict_types=1);

namespace VmEngine\WebMS;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use VmEngine\WebMS\Contracts\PrincipalResolver;
use VmEngine\WebMS\Http\Middleware\CanAny;
use VmEngine\WebMS\Http\Middleware\DispatchRoute;
use VmEngine\WebMS\Http\Middleware\RedirectRootToDefaultLocale;
use VmEngine\WebMS\Http\Middleware\SecureHeaders;
use VmEngine\WebMS\Http\Middleware\SetLocale;
use VmEngine\WebMS\Models\CmsAlbum;
use VmEngine\WebMS\Models\CmsAlbumImage;
use VmEngine\WebMS\Models\CmsArticle;
use VmEngine\WebMS\Models\CmsBuilderPage;
use VmEngine\WebMS\Models\CmsCategory;
use VmEngine\WebMS\Models\CmsDownload;
use VmEngine\WebMS\Models\CmsDownloadFile;
use VmEngine\WebMS\Models\CmsMenuItem;
use VmEngine\WebMS\Models\CmsPage;
use VmEngine\WebMS\Models\CmsSection;
use VmEngine\WebMS\Observers\CmsAlbumImageObserver;
use VmEngine\WebMS\Observers\CmsAlbumObserver;
use VmEngine\WebMS\Observers\CmsArticleObserver;
use VmEngine\WebMS\Observers\CmsBuilderPageObserver;
use VmEngine\WebMS\Observers\CmsCategoryObserver;
use VmEngine\WebMS\Observers\CmsDownloadFileObserver;
use VmEngine\WebMS\Observers\CmsDownloadObserver;
use VmEngine\WebMS\Observers\CmsMenuItemObserver;
use VmEngine\WebMS\Observers\CmsPageObserver;
use VmEngine\WebMS\Observers\CmsSectionObserver;
use VmEngine\WebMS\Principals\SpatiePrincipals;
use VmEngine\WebMS\Principals\UserPrincipals;
use VmEngine\WebMS\Routing\RouteRegistry;
use VmEngine\WebMS\Services\Analytics\FakeGoogleApiClient;
use VmEngine\WebMS\Services\Analytics\GoogleApiClient;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsCustomFieldService;
use VmEngine\WebMS\Settings\WebmsSettings;
use VmEngine\WebMS\Support\Abilities;
use VmEngine\WebMS\Support\CmsWidgetRegistry;

class WebMSServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/webms.php', 'webms');
        $this->mergeConfigFrom(__DIR__.'/../config/webms-purifier.php', 'purifier.settings.webms_rte');

        $this->app->singleton(RouteRegistry::class);
        $this->app->scoped(WebmsSettings::class);

        $this->app->singleton(PrincipalResolver::class, function (Application $app): PrincipalResolver {
            $driver = (string) config('webms.principals', 'users');

            return match ($driver) {
                'users' => new UserPrincipals,
                'spatie' => new SpatiePrincipals,
                default => $app->make($driver),
            };
        });
        $this->app->scoped(CmsAccessService::class);
        $this->app->scoped(CmsCustomFieldService::class);
        $this->app->singleton(CmsWidgetRegistry::class);

        // Dev-only dummy Google data for the Analytics dashboard. Never in production,
        // and never under tests, so a host's local flag can't leak into the suite.
        if (config('webms.analytics.fake') && ! $this->app->environment(['production', 'testing'])) {
            $this->app->bind(GoogleApiClient::class, FakeGoogleApiClient::class);
        }

        // Pin the primary content locale before any middleware runs:
        // app()->setLocale() rewrites config('app.locale') per request.
        config(['webms.primary_locale' => config('webms.primary_locale') ?: config('app.locale')]);
    }

    public function boot(): void
    {
        // Without an explicit admin.layout the admin renders in the host app's own layout.
        $this->app->booted(static function (): void {
            if (! config('webms.admin.layout')) {
                config(['webms.admin.layout' => view()->exists('layouts::app') ? 'layouts::app' : 'webms::layouts.admin']);
            }
        });

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'webms');
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'webms');
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        Livewire::addNamespace('webms', viewPath: __DIR__.'/../resources/views/livewire');
        Blade::componentNamespace('VmEngine\\WebMS\\View\\Components', 'webms');
        Blade::if('webmsCan', fn (string $abilities): bool => Abilities::any($abilities));
        Blade::if('webmsDev', fn (): bool => WebMS::isDev());

        $this->embedHtml5MediaSources();
        $this->registerObservers();
        $this->registerSecurityHeaders();
        $this->registerAdminRouting();
        $this->registerPublicRouting();

        if ($this->app->runningInConsole()) {
            $this->commands([
                Console\Commands\SanitizeContentCommand::class,
                Console\Commands\SearchReindexCommand::class,
                Console\Commands\PruneMediaGalleriesCommand::class,
            ]);

            $this->publishes([__DIR__.'/../config/webms.php' => config_path('webms.php')], 'webms-config');
            $this->publishes([__DIR__.'/../resources/views' => resource_path('views/vendor/webms')], 'webms-views');
            $this->publishes([__DIR__.'/../lang' => $this->app->langPath('vendor/webms')], 'webms-lang');
        }
    }

    /**
     * Locale handling plus the catch-all that serves registry paths. It is a
     * Laravel fallback route, which the router always matches last, so every
     * host route wins whenever it was registered.
     */
    /**
     * Package assets (always) and the admin screens (when webms.admin.enabled):
     * prefix webms.admin.prefix, names "webms.admin.*", the configured middleware
     * plus the webms.admin.ability gate. "webms.can:a,b" checks any-of abilities.
     */
    private function registerAdminRouting(): void
    {
        $router = $this->app->make(Router::class);
        $router->aliasMiddleware('webms.can', CanAny::class);
        Livewire::addPersistentMiddleware([CanAny::class]);

        Route::middleware('web')->group(__DIR__.'/../routes/assets.php');

        if (! config('webms.admin.enabled', true)) {
            return;
        }

        $middleware = [
            ...(array) config('webms.admin.middleware', ['web', 'auth']),
            'webms.can:'.config('webms.admin.ability', 'webms.access'),
        ];

        if (! config('webms.csp.global', false)) {
            $middleware[] = SecureHeaders::class;
        }

        Route::prefix(trim((string) config('webms.admin.prefix', 'admin/cms'), '/'))
            ->middleware($middleware)
            ->name('webms.admin.')
            ->group(__DIR__.'/../routes/admin.php');
    }

    private function registerPublicRouting(): void
    {
        Livewire::addPersistentMiddleware([SetLocale::class]);

        $this->app->make(Router::class)->pushMiddlewareToGroup('web', RedirectRootToDefaultLocale::class);

        Route::middleware($this->publicMiddleware())->group(__DIR__.'/../routes/web.php');
        Route::middleware($this->publicMiddleware())->group(__DIR__.'/../routes/override.php');

        Route::fallback(fn () => abort(404))
            ->middleware([...$this->publicMiddleware(), DispatchRoute::class])
            ->name('webms.dispatch');
    }

    /**
     * With webms.csp.global the security headers cover every `web` request;
     * otherwise only WebMS routes get them (see publicMiddleware()).
     */
    private function registerSecurityHeaders(): void
    {
        if (config('webms.csp.enabled', true) && config('webms.csp.global', false)) {
            $this->app->make(Router::class)->pushMiddlewareToGroup('web', SecureHeaders::class);
        }
    }

    /**
     * Middleware for WebMS public routes (catch-all, downloads, feeds, sitemap).
     *
     * @return list<string>
     */
    private function publicMiddleware(): array
    {
        return config('webms.csp.global', false)
            ? ['web', SetLocale::class]
            : ['web', SetLocale::class, SecureHeaders::class];
    }

    private function registerObservers(): void
    {
        CmsPage::observe(CmsPageObserver::class);
        CmsSection::observe(CmsSectionObserver::class);
        CmsCategory::observe(CmsCategoryObserver::class);
        CmsArticle::observe(CmsArticleObserver::class);
        CmsAlbum::observe(CmsAlbumObserver::class);
        CmsAlbumImage::observe(CmsAlbumImageObserver::class);
        CmsDownload::observe(CmsDownloadObserver::class);
        CmsDownloadFile::observe(CmsDownloadFileObserver::class);
        CmsMenuItem::observe(CmsMenuItemObserver::class);
        CmsBuilderPage::observe(CmsBuilderPageObserver::class);
    }

    /**
     * mews/purifier's html5 definition types <video>/<source> `src` and `poster`
     * as plain link URIs, so URI.DisableExternalResources never applies to them.
     * Retype them as embedded resources (like <img src>) so webms_rte's local-only
     * media rule holds. The rev bump invalidates HTMLPurifier's cached definition.
     */
    private function embedHtml5MediaSources(): void
    {
        $key = 'purifier.settings.custom_definition';
        $definition = config($key);

        if (! is_array($definition) || empty($definition['elements'])) {
            return;
        }

        foreach ($definition['elements'] as $index => $element) {
            if (! in_array($element[0] ?? null, ['video', 'source'], true)) {
                continue;
            }

            foreach (['src', 'poster'] as $attribute) {
                if (isset($element[4][$attribute])) {
                    $definition['elements'][$index][4][$attribute] = 'URI#embedded';
                }
            }
        }

        $definition['rev'] = (int) ($definition['rev'] ?? 1) + 1;

        config([$key => $definition]);
    }
}
