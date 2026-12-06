<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Concerns;

/**
 * Feeds a list's `<x-ui::filter-bar>`: whether the search or any filter is applied, and a
 * reset that clears them. The component names its filter properties in `listFilters()`.
 *
 * @phpstan-ignore trait.unused
 */
trait WithListFilters
{
    /**
     * Filter properties besides the `$q` search, e.g. ['filterStatus'].
     *
     * @return array<int, string>
     */
    abstract protected function listFilters(): array;

    public function hasActiveFilters(): bool
    {
        foreach (['q', ...$this->listFilters()] as $property) {
            if (! in_array($this->{$property}, ['', null], true)) {
                return true;
            }
        }

        return false;
    }

    public function resetFilters(): void
    {
        $this->reset(['q', ...$this->listFilters()]);
        if (method_exists($this, 'resetPage')) {
            $this->resetPage();
        }
    }
}
