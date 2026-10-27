<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Support;

class FrontendViewResolver
{
    public static function layout(?string $custom = null): string
    {
        if ($custom && view()->exists($custom)) {
            return $custom;
        }

        return (string) config('webms.frontend.layout', 'webms::layouts.frontend');
    }

    public static function view(?string $custom, string $default): string
    {
        return ($custom && view()->exists($custom)) ? $custom : $default;
    }
}
