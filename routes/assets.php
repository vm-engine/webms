<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use VmEngine\WebMS\Http\Controllers\AssetController;

/*
 * Always registered: admin and public pages load the package CSS/JS/fonts and
 * the vendored editor from here. The controller only serves whitelisted files.
 */
Route::get('/'.trim((string) config('webms.assets_prefix', 'webms-assets'), '/').'/{file}', AssetController::class)
    ->where('file', '[A-Za-z0-9._-]+(/[A-Za-z0-9._-]+)?')
    ->name('webms.assets');
