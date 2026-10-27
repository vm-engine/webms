<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use VmEngine\WebMS\Models\CmsDownload;

/**
 * @extends Factory<CmsDownload>
 */
class CmsDownloadFactory extends Factory
{
    protected $model = CmsDownload::class;

    public function definition(): array
    {
        $title = rtrim($this->faker->unique()->sentence(3, false), '.');

        return [
            'title' => ucwords($title),
            'slug' => Str::slug($title),
            'description' => $this->faker->sentence(),
            'status' => 'active',
            'visibility' => 'public',
            'sort_order' => rand(0, 10),
        ];
    }

    public function inactive(): static
    {
        return $this->state(['status' => 'inactive']);
    }

    public function protected(): static
    {
        return $this->state(['visibility' => 'protected']);
    }
}
