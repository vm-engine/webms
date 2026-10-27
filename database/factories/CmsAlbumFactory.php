<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use VmEngine\WebMS\Enums\AlbumType;
use VmEngine\WebMS\Models\CmsAlbum;

/**
 * @extends Factory<CmsAlbum>
 */
class CmsAlbumFactory extends Factory
{
    protected $model = CmsAlbum::class;

    public function definition(): array
    {
        $title = rtrim($this->faker->unique()->sentence(3, false), '.');

        return [
            'title' => ucwords($title),
            'slug' => Str::slug($title),
            'description' => $this->faker->sentence(),
            'type' => AlbumType::Normal,
            'status' => 'active',
            'sort_order' => rand(0, 10),
        ];
    }

    public function banner(): static
    {
        return $this->state(['type' => AlbumType::Banner]);
    }

    public function inactive(): static
    {
        return $this->state(['status' => 'inactive']);
    }
}
