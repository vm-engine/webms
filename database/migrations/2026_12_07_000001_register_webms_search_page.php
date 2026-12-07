<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use VmEngine\WebMS\Services\CmsRouteSyncService;

/** Without this, /search is a 404 until someone runs webms:search-reindex. */
return new class extends Migration
{
    public function up(): void
    {
        app(CmsRouteSyncService::class)->syncSearchPage();
    }
};
