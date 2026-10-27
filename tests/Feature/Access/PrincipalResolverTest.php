<?php

declare(strict_types=1);

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Auth\User as PlainUser;
use Spatie\Permission\Models\Role;
use VmEngine\WebMS\Contracts\PrincipalResolver;
use VmEngine\WebMS\Principals\SpatiePrincipals;
use VmEngine\WebMS\Principals\UserPrincipals;

it('defaults to user-only principals', function () {
    $resolver = app(PrincipalResolver::class);
    $user = webmsUser();

    expect($resolver)->toBeInstanceOf(UserPrincipals::class)
        ->and($resolver->keysFor($user))->toBe(['user:'.$user->id]);
});

it('searches and loads users by name or email', function () {
    $alice = webmsUser();
    $alice->forceFill(['name' => 'Alice Admin'])->save();

    $resolver = app(PrincipalResolver::class);
    $found = $resolver->search('alice');

    expect($found)->toBe([['value' => 'user:'.$alice->id, 'label' => __('webms::access.principal_user', ['name' => 'Alice Admin'])]])
        ->and($resolver->load(['user:'.$alice->id, 'role:9', 'junk']))->toBe($found);
});

it('adds spatie roles with the spatie driver', function () {
    $resolver = usePrincipals('spatie');
    $editor = Role::create(['name' => 'editor', 'guard_name' => 'web']);
    $user = webmsUser();
    $user->assignRole($editor);

    expect($resolver)->toBeInstanceOf(SpatiePrincipals::class)
        ->and($resolver->keysFor($user))->toBe(['user:'.$user->id, 'role:'.$editor->id])
        ->and($resolver->search('edit'))->toContain(['value' => 'role:'.$editor->id, 'label' => __('webms::access.principal_role', ['name' => 'editor'])])
        ->and($resolver->load(['role:'.$editor->id]))->toHaveCount(1);
});

it('refuses a user model without HasRoles in the spatie driver', function () {
    $user = new PlainUser;
    $user->id = 1;

    usePrincipals('spatie')->keysFor($user);
})->throws(LogicException::class, 'HasRoles');

it('resolves a custom resolver class', function () {
    $custom = new class implements PrincipalResolver
    {
        public function keysFor(Authenticatable $user): array
        {
            return ['team:1'];
        }

        public function search(string $query, int $limit = 10): array
        {
            return [];
        }

        public function load(array $keys): array
        {
            return [];
        }
    };

    expect(usePrincipals($custom::class)->keysFor(webmsUser()))->toBe(['team:1']);
});
