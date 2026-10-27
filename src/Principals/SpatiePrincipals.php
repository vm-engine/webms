<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Principals;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use LogicException;
use Spatie\Permission\Models\Role;

/**
 * Users plus spatie/laravel-permission roles ("role:{id}").
 */
class SpatiePrincipals extends UserPrincipals
{
    public function __construct()
    {
        if (! class_exists(Role::class)) {
            throw new LogicException('The spatie principals driver needs spatie/laravel-permission.');
        }
    }

    public function keysFor(Authenticatable $user): array
    {
        if (! method_exists($user, 'roles')) {
            throw new LogicException('The spatie principals driver needs a user model using Spatie\Permission\Traits\HasRoles.');
        }

        $keys = parent::keysFor($user);

        foreach ($user->roles()->pluck('id') as $roleId) {
            $keys[] = 'role:'.$roleId;
        }

        return $keys;
    }

    public function search(string $query, int $limit = 10): array
    {
        $roles = Role::query()->where('name', 'like', '%'.$query.'%')->limit($limit)->get();

        return [...$this->roleOptions($roles), ...parent::search($query, $limit)];
    }

    public function load(array $keys): array
    {
        $ids = $this->idsOfType($keys, 'role');
        $roles = $ids === [] ? [] : $this->roleOptions(Role::query()->whereKey($ids)->get());

        return [...$roles, ...parent::load($keys)];
    }

    /**
     * @param  iterable<Model>  $roles
     * @return list<array{value: string, label: string}>
     */
    private function roleOptions(iterable $roles): array
    {
        $options = [];

        foreach ($roles as $role) {
            $options[] = [
                'value' => 'role:'.$role->getKey(),
                'label' => __('webms::access.principal_role', ['name' => (string) $role->getAttribute('name')]),
            ];
        }

        return $options;
    }
}
