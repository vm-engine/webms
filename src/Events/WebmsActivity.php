<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Events;

use Illuminate\Foundation\Events\Dispatchable;

/**
 * Fired after every user-initiated WebMS write (create, update, delete,
 * reorder, settings). WebMS registers no listener: hosts log it however
 * they like.
 */
final readonly class WebmsActivity
{
    use Dispatchable;

    /**
     * @param  string  $action  e.g. "webms.page.12.update"
     * @param  string  $subject  e.g. "page.12"
     */
    public function __construct(
        public int|string $userId,
        public string $action,
        public string $description,
        public string $subject,
    ) {}
}
