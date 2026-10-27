<?php

declare(strict_types=1);

namespace VmEngine\WebMS\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use VmEngine\WebMS\Models\CmsDownload;
use VmEngine\WebMS\Models\CmsDownloadFile;

/**
 * @extends Factory<CmsDownloadFile>
 */
class CmsDownloadFileFactory extends Factory
{
    protected $model = CmsDownloadFile::class;

    public function definition(): array
    {
        return [
            'download_id' => CmsDownload::factory(),
            'file_id' => null,
            'title' => rtrim($this->faker->sentence(3, false), '.'),
            'description' => $this->faker->sentence(),
            'sort_order' => rand(0, 10),
        ];
    }
}
