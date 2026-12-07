<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Enums;

enum ArticleStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Scheduled = 'scheduled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => (string) __('webms::labels.status_draft'),
            self::Published => (string) __('webms::labels.status_published'),
            self::Scheduled => (string) __('webms::labels.status_scheduled'),
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::Draft->value => self::Draft->label(),
            self::Published->value => self::Published->label(),
            self::Scheduled->value => self::Scheduled->label(),
        ];
    }
}
