<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Support;

use Illuminate\Http\Request;
use VmEngine\WebMS\Http\Middleware\DispatchRoute;
use VmEngine\WebMS\Models\CmsAlbum;
use VmEngine\WebMS\Models\CmsArticle;
use VmEngine\WebMS\Models\CmsCategory;
use VmEngine\WebMS\Models\CmsDownload;
use VmEngine\WebMS\Models\CmsPage;
use VmEngine\WebMS\Models\CmsSection;

/**
 * Carries the directives of the content a viewer is showing to {@see DispatchRoute},
 * which sends them as X-Robots-Tag: a header also covers custom views and layouts.
 */
class Robots
{
    private const ATTRIBUTE = 'webms.robots';

    public static function apply(CmsPage|CmsSection|CmsCategory|CmsArticle|CmsAlbum|CmsDownload $content): void
    {
        request()->attributes->set(self::ATTRIBUTE, $content->robotsDirectives());
    }

    /**
     * @return list<string>
     */
    public static function of(Request $request): array
    {
        return $request->attributes->get(self::ATTRIBUTE, []);
    }
}
