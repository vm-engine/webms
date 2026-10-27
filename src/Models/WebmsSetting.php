<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A runtime-editable WebMS setting (analytics, encrypted Google key, …).
 *
 * @property int $id
 * @property string $key
 * @property string|null $value
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class WebmsSetting extends Model
{
    protected $table = 'webms_settings';

    protected $fillable = ['key', 'value'];
}
