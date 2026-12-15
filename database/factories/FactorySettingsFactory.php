<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ProjectStack;
use App\Models\FactorySettings;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FactorySettings>
 */
class FactorySettingsFactory extends Factory
{
    protected $model = FactorySettings::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            ...ProjectStack::Laravel->factoryDefaults(),
            'preview_port' => fake()->unique()->numberBetween(9000, 9999),
            'preview_url' => 'https://preview.example.com',
        ];
    }
}
