<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use VmEngine\WebMS\Enums\ArticleStatus;
use VmEngine\WebMS\Models\CmsArticle;
use VmEngine\WebMS\Models\CmsSection;

/**
 * @extends Factory<CmsArticle>
 */
class CmsArticleFactory extends Factory
{
    protected $model = CmsArticle::class;

    public function definition(): array
    {
        $title = $this->faker->unique()->sentence(4);
        $body = $this->faker->text(1500);

        return [
            'section_id' => CmsSection::factory(),
            'category_id' => null,
            'title' => $title,
            'slug' => Str::slug($title),
            'body' => $body,
            'excerpt' => $this->faker->sentence(15),
            'status' => ArticleStatus::Published,
            'published_at' => now()->subDays(rand(1, 30)),
            'is_featured' => $this->faker->boolean(20),
            'sort_order' => rand(0, 10),
            'read_time' => CmsArticle::computeReadTime($body),
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => ArticleStatus::Draft, 'published_at' => null]);
    }

    public function featured(): static
    {
        return $this->state(['is_featured' => true]);
    }
}
