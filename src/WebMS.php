<?php

declare(strict_types=1);

namespace VmEngine\WebMS;

use Illuminate\Database\Eloquent\Model;
use VmEngine\FileManager\FileManagerServiceProvider;
use VmEngine\WebMS\Services\CmsAccessService;

final class WebMS
{
    /**
     * Whether file fields and the editor use vm-engine/file-manager's picker.
     * Config `webms.file_manager`: 'auto' (when installed), true or false.
     */
    public static function fileManagerEnabled(): bool
    {
        $setting = config('webms.file_manager', 'auto');

        if (is_bool($setting)) {
            return $setting && self::fileManagerInstalled();
        }

        return self::fileManagerInstalled();
    }

    /**
     * Whether the signed-in user is a WebMS developer (webms.access.bypass, or a
     * Gate::before super-admin): bypasses access lists and edits field schemas.
     */
    public static function isDev(): bool
    {
        $user = auth()->user();

        return $user !== null && app(CmsAccessService::class)->isDev($user);
    }

    /**
     * Custom view and layout names pick which Blade file renders, so only developers may write
     * them. For anyone else the keys are dropped: stored values stay, new records get none.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function developerFields(array $data): array
    {
        return self::isDev() ? $data : array_diff_key($data, array_flip(['custom_view', 'custom_layout', 'custom_category_view', 'custom_article_view']));
    }

    /**
     * The host's user model (auth.providers.users.model).
     *
     * @return class-string<Model>
     */
    public static function userModel(): string
    {
        /** @var class-string<Model> $model */
        $model = config('auth.providers.users.model');

        return $model;
    }

    /**
     * Installed and active: the package can sit in vendor/ without its provider being registered
     * (composer dont-discover), in which case its `filemanager::` components do not exist.
     */
    private static function fileManagerInstalled(): bool
    {
        return class_exists(FileManagerServiceProvider::class)
            && app()->providerIsLoaded(FileManagerServiceProvider::class);
    }
}
