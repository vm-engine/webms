<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use VmEngine\WebMS\Models\CmsMenu;

/**
 * @extends Factory<CmsMenu>
 */
class CmsMenuFactory extends Factory
{
    protected $model = CmsMenu::class;

    public function definition(): array
    {
        return [
            'name' => rtrim($this->faker->sentence(2, false), '.'),
            'position' => $this->faker->randomElement(['header', 'footer', 'sidebar']),
            'description' => $this->faker->sentence(),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
