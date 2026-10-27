<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A public path served by a WebMS handler (the slug registry behind the catch-all route).
 *
 * @property int $id
 * @property string $slug
 * @property string $handler
 * @property string $handler_type
 * @property array<string, mixed>|null $params
 * @property bool $is_active
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class WebmsRoute extends Model
{
    protected $table = 'webms_routes';

    protected $fillable = [
        'slug',
        'handler',
        'handler_type',
        'params',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'params' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
