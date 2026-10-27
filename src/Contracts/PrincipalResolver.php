<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Contracts;

use Illuminate\Contracts\Auth\Authenticatable;

/**
 * Who per-item access lists (view / manage) can name. Principals are keys of
 * the form "{type}:{id}", e.g. "user:5" or "role:2".
 */
interface PrincipalResolver
{
    /**
     * Every principal key the user matches (themself plus any groups).
     *
     * @return list<string>
     */
    public function keysFor(Authenticatable $user): array;

    /**
     * Picker search for the Access panel.
     *
     * @return list<array{value: string, label: string}>
     */
    public function search(string $query, int $limit = 10): array;

    /**
     * Labels for stored principal keys.
     *
     * @param  list<string>  $keys
     * @return list<array{value: string, label: string}>
     */
    public function load(array $keys): array;
}
