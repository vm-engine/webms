<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Traits;

use Illuminate\Database\Eloquent\Model;

/** Form object side of {@see HasRobotsDirectives}. */
trait HasRobotsFields
{
    public bool $noindex = false;

    public bool $nofollow = false;

    private function fillRobots(Model $model): void
    {
        $config = $model->getAttribute('config') ?? [];
        $this->noindex = (bool) ($config['noindex'] ?? false);
        $this->nofollow = (bool) ($config['nofollow'] ?? false);
    }

    /**
     * @return array{noindex: bool, nofollow: bool}
     */
    private function robotsConfig(): array
    {
        return ['noindex' => $this->noindex, 'nofollow' => $this->nofollow];
    }
}
