<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use VmEngine\WebMS\Models\WebmsFile;

/**
 * @extends Factory<WebmsFile>
 */
class WebmsFileFactory extends Factory
{
    protected $model = WebmsFile::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->slug(2).'.jpg';

        return [
            'disk' => 'public',
            'path' => 'webms/uploads/'.$name,
            'filename' => $name,
            'original_name' => $name,
            'extension' => 'jpg',
            'mime_type' => 'image/jpeg',
            'size' => 1024,
            'source' => WebmsFile::SOURCE_UPLOAD,
        ];
    }

    public function pdf(): static
    {
        return $this->state(function (): array {
            $name = $this->faker->unique()->slug(2).'.pdf';

            return ['path' => 'webms/uploads/'.$name, 'filename' => $name, 'original_name' => $name, 'extension' => 'pdf', 'mime_type' => 'application/pdf'];
        });
    }
}
