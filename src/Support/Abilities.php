<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Support;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Gate;

/**
 * Every Gate ability WebMS checks, plus "any of" helpers for the admin.
 * Define them as gates (or spatie permissions) in the host app.
 */
final class Abilities
{
    public const ALL = [
        'webms.access',
        'webms.access.bypass',
        'webms.access.update',
        'webms.page.create', 'webms.page.read', 'webms.page.update', 'webms.page.delete',
        'webms.page.publish.read', 'webms.page.publish.update',
        'webms.builder.create', 'webms.builder.read', 'webms.builder.update', 'webms.builder.delete',
        'webms.builder.publish.read', 'webms.builder.publish.update',
        'webms.article.create', 'webms.article.read', 'webms.article.update', 'webms.article.delete',
        'webms.article.publish.read', 'webms.article.publish.update',
        'webms.article.section.create', 'webms.article.section.read', 'webms.article.section.update', 'webms.article.section.delete',
        'webms.article.category.create', 'webms.article.category.read', 'webms.article.category.update', 'webms.article.category.delete',
        'webms.gallery.album.create', 'webms.gallery.album.read', 'webms.gallery.album.update', 'webms.gallery.album.delete',
        'webms.gallery.banner.create', 'webms.gallery.banner.read', 'webms.gallery.banner.update', 'webms.gallery.banner.delete',
        'webms.gallery.image.create', 'webms.gallery.image.read', 'webms.gallery.image.update', 'webms.gallery.image.delete',
        'webms.menu.create', 'webms.menu.read', 'webms.menu.update', 'webms.menu.delete',
        'webms.tag.create', 'webms.tag.read', 'webms.tag.update', 'webms.tag.delete',
        'webms.download.category.create', 'webms.download.category.read', 'webms.download.category.update', 'webms.download.category.delete',
        'webms.download.file.create', 'webms.download.file.read', 'webms.download.file.update', 'webms.download.file.delete',
        'webms.analytics.read', 'webms.analytics.update',
        'webms.settings.read', 'webms.settings.update',
        'webms.search_term.read', 'webms.search_term.update', 'webms.search_term.delete',
    ];

    /**
     * Abort unless the user holds one of the abilities, or may bypass access lists.
     * For actions with no item to ask CmsAccessService about.
     */
    public static function authorize(string $abilities): void
    {
        abort_unless(self::any($abilities.'|webms.access.bypass'), 403);
    }

    /**
     * Whether the user holds any of the given abilities. "a|b" lists
     * alternatives; "webms.gallery.any" means any ability under that prefix.
     */
    public static function any(string $abilities, ?Authenticatable $user = null): bool
    {
        $user ??= auth()->user();

        if ($user === null) {
            return false;
        }

        $gate = Gate::forUser($user);

        foreach (self::expand($abilities) as $ability) {
            if ($gate->allows($ability)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<string>
     */
    private static function expand(string $abilities): array
    {
        $expanded = [];

        foreach (array_filter(array_map('trim', explode('|', $abilities))) as $ability) {
            if (! str_ends_with($ability, '.any')) {
                $expanded[] = $ability;

                continue;
            }

            $prefix = substr($ability, 0, -3);

            foreach (self::ALL as $known) {
                if (str_starts_with($known, $prefix)) {
                    $expanded[] = $known;
                }
            }
        }

        return array_values(array_unique($expanded));
    }
}
