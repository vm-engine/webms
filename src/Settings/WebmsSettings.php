<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Settings;

use VmEngine\WebMS\Models\WebmsSetting;

/**
 * Key/value store for settings edited at runtime from the admin Settings
 * screen (replaces Synapse's dbconf()). Values are strings; callers encode
 * structured values as JSON. Static defaults live in config/webms.php.
 */
class WebmsSettings
{
    /** @var array<string, string|null>|null */
    private ?array $cache = null;

    public function get(string $key, mixed $default = null): mixed
    {
        $values = $this->all();

        return array_key_exists($key, $values) && $values[$key] !== null ? $values[$key] : $default;
    }

    /**
     * @param  array<string, string|null>  $values
     */
    public function set(array $values): void
    {
        foreach ($values as $key => $value) {
            WebmsSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $this->cache = null;
    }

    public function forget(string $key): void
    {
        WebmsSetting::where('key', $key)->delete();

        $this->cache = null;
    }

    /**
     * @return array<string, string|null>
     */
    private function all(): array
    {
        return $this->cache ??= WebmsSetting::query()->pluck('value', 'key')->all();
    }
}
