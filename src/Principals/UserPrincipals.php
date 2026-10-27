<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Principals;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use VmEngine\WebMS\Contracts\PrincipalResolver;
use VmEngine\WebMS\WebMS;

/**
 * Access lists name individual users only ("user:{id}").
 */
class UserPrincipals implements PrincipalResolver
{
    public function keysFor(Authenticatable $user): array
    {
        return ['user:'.$user->getAuthIdentifier()];
    }

    public function search(string $query, int $limit = 10): array
    {
        $like = '%'.$query.'%';
        $model = WebMS::userModel();
        $hasUsername = Schema::hasColumn((new $model)->getTable(), 'username');

        $users = $model::query()
            ->where(function (Builder $q) use ($like, $hasUsername): void {
                $q->where('name', 'like', $like)->orWhere('email', 'like', $like);

                if ($hasUsername) {
                    $q->orWhere('username', 'like', $like);
                }
            })
            ->limit($limit)
            ->get();

        return $this->userOptions($users);
    }

    public function load(array $keys): array
    {
        $ids = $this->idsOfType($keys, 'user');

        return $ids === [] ? [] : $this->userOptions(WebMS::userModel()::query()->whereKey($ids)->get());
    }

    /**
     * @param  iterable<Model>  $users
     * @return list<array{value: string, label: string}>
     */
    protected function userOptions(iterable $users): array
    {
        $options = [];

        foreach ($users as $user) {
            $options[] = [
                'value' => 'user:'.$user->getKey(),
                'label' => __('webms::access.principal_user', ['name' => (string) $user->getAttribute('name')]),
            ];
        }

        return $options;
    }

    /**
     * @param  list<string>  $keys
     * @return list<int>
     */
    protected function idsOfType(array $keys, string $type): array
    {
        $ids = [];

        foreach ($keys as $key) {
            if (preg_match('/^'.$type.':(\d+)$/', $key, $match) === 1) {
                $ids[] = (int) $match[1];
            }
        }

        return $ids;
    }
}
