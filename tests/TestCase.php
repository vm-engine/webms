<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Tests;

use Carbon\Laravel\ServiceProvider;
use Flux\FluxServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Livewire\LivewireServiceProvider;
use Mews\Purifier\PurifierServiceProvider;
use Orchestra\Testbench\Concerns\WithLaravelMigrations;
use Orchestra\Testbench\TestCase as Orchestra;
use Spatie\Permission\PermissionServiceProvider;
use VmEngine\FileManager\FileManagerServiceProvider;
use VmEngine\UiKit\UiKitServiceProvider;
use VmEngine\WebMS\Tests\Fixtures\User;
use VmEngine\WebMS\WebMSServiceProvider;

abstract class TestCase extends Orchestra
{
    use WithLaravelMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        // The admin layout loads the host's Vite assets; the testbench app has none.
        $this->withoutVite();

        // Real web requests get $errors from ShareErrorsFromSession; Flux fields read it.
        View::share('errors', new ViewErrorBag);

        User::$abilities = [];

        Gate::before(fn ($user, string $ability): ?bool => in_array($ability, User::$abilities[$user->getKey()] ?? [], true) ? true : null);
    }

    /**
     * Tests may switch to "production" (analytics, CSP); WithLaravelMigrations
     * rolls back in tearDown, and migrate:rollback asks for confirmation in
     * production. Restore the testing environment first.
     */
    protected function tearDown(): void
    {
        $this->app?->detectEnvironment(fn (): string => 'testing');

        parent::tearDown();
    }

    /**
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        $providers = [
            ServiceProvider::class, // syncs Carbon locale with app locale (auto-discovered in real apps)
            LivewireServiceProvider::class,
            FluxServiceProvider::class,
            UiKitServiceProvider::class,
            PurifierServiceProvider::class,
            PermissionServiceProvider::class,
            WebMSServiceProvider::class,
        ];

        // vm-engine/file-manager is optional (composer suggest), so tests run without it too.
        if (class_exists(FileManagerServiceProvider::class)) {
            array_splice($providers, 5, 0, [FileManagerServiceProvider::class]);
        }

        return $providers;
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('k', 32)));
        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('webms.multi_language', false);
        // Enforce FKs like MySQL/Postgres do (cascade / null-on-delete behaviour is tested).
        $app['config']->set('database.connections.testing.foreign_key_constraints', true);

        // Hosts provide a login route; unauthenticated users are sent to it.
        $app['router']->get('/login', fn () => 'login')->name('login');

        // Test-only migrations (spatie permission tables). defineDatabaseMigrations()
        // isn't called under Pest, so register the path on the migrator directly.
        $app->afterResolving('migrator', fn ($migrator) => $migrator->path(__DIR__.'/migrations'));
    }
}
