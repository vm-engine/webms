<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Tests\Fixtures;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Test user. Abilities are granted through the Gate::before hook in
 * TestCase, keyed by user id, so tests never need a permissions schema.
 */
class User extends Authenticatable
{
    use HasRoles;

    protected $table = 'users';

    protected $guarded = [];

    /** @var array<int|string, list<string>> user id => ability names */
    public static array $abilities = [];
}
