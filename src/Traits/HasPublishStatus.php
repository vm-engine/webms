<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Traits;

use VmEngine\WebMS\Support\Abilities;

/**
 * Putting content live needs "webms.{module}.publish.update". Without it a form may keep
 * the stored status or fall back to draft, and the stored publication dates stay put.
 */
trait HasPublishStatus
{
    abstract public function publishModule(): string;

    abstract public function storedStatus(): ?string;

    public function canPublish(): bool
    {
        return Abilities::any("webms.{$this->publishModule()}.publish.update|webms.access.bypass");
    }

    /**
     * @return list<string>
     */
    public function allowedStatuses(): array
    {
        return $this->canPublish()
            ? ['draft', 'published', 'scheduled']
            : array_values(array_unique(['draft', $this->storedStatus() ?? 'draft']));
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public function statusOptions(): array
    {
        return array_map(fn (string $status): array => ['value' => $status, 'label' => (string) __("webms::labels.status_{$status}")], $this->allowedStatuses());
    }
}
