<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use VmEngine\WebMS\Models\CmsAlbum;
use VmEngine\WebMS\Models\CmsAlbumImage;

/**
 * @extends Factory<CmsAlbumImage>
 */
class CmsAlbumImageFactory extends Factory
{
    protected $model = CmsAlbumImage::class;

    public function definition(): array
    {
        return [
            'album_id' => CmsAlbum::factory(),
            'file_id' => null,
            'title' => rtrim($this->faker->sentence(3, false), '.'),
            'caption' => $this->faker->sentence(),
            'sort_order' => rand(0, 10),
        ];
    }
}
