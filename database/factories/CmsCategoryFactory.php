<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use VmEngine\WebMS\Models\CmsCategory;
use VmEngine\WebMS\Models\CmsSection;

/**
 * @extends Factory<CmsCategory>
 */
class CmsCategoryFactory extends Factory
{
    protected $model = CmsCategory::class;

    public function definition(): array
    {
        $title = rtrim($this->faker->unique()->sentence(2, false), '.');

        return [
            'section_id' => CmsSection::factory(),
            'title' => ucwords($title),
            'slug' => Str::slug($title),
            'description' => $this->faker->sentence(),
            'status' => 'published',
            'sort_order' => rand(0, 10),
            'inherit_config' => true,
        ];
    }
}
