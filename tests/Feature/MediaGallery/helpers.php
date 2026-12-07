<?php

declare(strict_types=1);

use VmEngine\WebMS\Models\WebmsFile;
use VmEngine\WebMS\Tests\Fixtures\User;

function mgImageFile(string $name = 'beach.jpg', string $mime = 'image/jpeg'): WebmsFile
{
    return WebmsFile::create([
        'disk' => 'public', 'path' => 'fm/public/'.$name,
        'filename' => $name, 'original_name' => $name, 'extension' => pathinfo($name, PATHINFO_EXTENSION),
        'mime_type' => $mime, 'size' => 1024, 'created_by' => auth()->id(),
    ]);
}

function mgAdmin(): User
{
    return webmsUser(array_map(fn (array $acl): string => implode('.', $acl), [['page'], ['article'], ['article', 'section'], ['download', 'category'], ['download', 'file']]));
}

function mgDev(): User
{
    return webmsDevUser();
}
