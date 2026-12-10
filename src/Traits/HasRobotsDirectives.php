<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Traits;

/**
 * Search engine directives stored in `config.noindex` / `config.nofollow`. Content also
 * takes those of whatever contains it (see robotsParents()), so a section's setting
 * covers its categories and articles.
 */
trait HasRobotsDirectives
{
    /**
     * @return list<string> "noindex" and/or "nofollow"
     */
    public function robotsDirectives(): array
    {
        $configs = array_map(
            fn (?object $model): array => $model->config ?? [],
            [$this, ...$this->robotsParents()],
        );

        return array_values(array_filter(
            ['noindex', 'nofollow'],
            fn (string $directive): bool => array_filter(array_column($configs, $directive)) !== [],
        ));
    }

    public function isNoindex(): bool
    {
        return in_array('noindex', $this->robotsDirectives(), true);
    }

    /**
     * @return list<object|null>
     */
    protected function robotsParents(): array
    {
        return [];
    }
}
