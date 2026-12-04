<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use VmEngine\FileManager\FileManagerServiceProvider;
use VmEngine\WebMS\Contracts\PrincipalResolver;
use VmEngine\WebMS\Tests\Fixtures\User;
use VmEngine\WebMS\Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->in('Feature');

/**
 * vm-engine/file-manager is only suggested; tests that need it skip when it is absent.
 */
function fileManagerInstalled(): bool
{
    return class_exists(FileManagerServiceProvider::class);
}

/**
 * Persisted admin user holding webms.access plus full CRUD on each module.
 *
 * @param  list<string>  $modules  e.g. ['page', 'article.section', 'gallery.album']
 * @param  list<string>  $extra  raw ability names
 */
function webmsUser(array $modules = [], array $extra = []): User
{
    $user = User::forceCreate([
        'name' => 'Test User',
        'email' => fake()->unique()->safeEmail(),
        'password' => 'secret',
    ]);

    $abilities = ['webms.access', ...$extra];

    foreach ($modules as $module) {
        foreach (['create', 'read', 'update', 'delete'] as $action) {
            $abilities[] = "webms.{$module}.{$action}";
        }
    }

    User::$abilities[$user->getKey()] = $abilities;

    return $user;
}

/**
 * Super-admin: passes every Gate check (replaces Synapse's isDev()).
 */
function webmsSuperUser(): User
{
    Gate::before(fn (): bool => true);

    return webmsUser();
}

/**
 * Admin who bypasses per-item access lists (replaces Synapse's dev role).
 */
function webmsDevUser(): User
{
    return webmsUser([], ['webms.access.bypass']);
}

/**
 * Switch the principals driver for the rest of the test.
 */
function usePrincipals(string $driver): PrincipalResolver
{
    config()->set('webms.principals', $driver);
    app()->forgetInstance(PrincipalResolver::class);
    app()->forgetScopedInstances();

    return app(PrincipalResolver::class);
}
