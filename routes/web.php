<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use VmEngine\WebMS\Http\Controllers\CmsDownloadController;

// File download streaming: enforces access control, serves with Content-Disposition: attachment.
Route::get('/'.trim((string) config('webms.frontend.download_prefix', 'webms-download'), '/').'/{id}', CmsDownloadController::class)
    ->whereNumber('id')
    ->name('webms.download.stream');
