<?php

declare(strict_types=1);

use VmEngine\WebMS\Tests\Fixtures\User;

/**
 * Custom-field test helpers shared across test files. Loaded with require_once
 * so each file works on its own (e.g. in a separate --parallel worker).
 */
function cfAdminUser(): User
{
    return webmsUser(array_map(fn (array $acl): string => implode('.', $acl), [['page'], ['article'], ['article', 'section'], ['gallery', 'album'], ['gallery', 'image'], ['download', 'category'], ['download', 'file']]));
}
