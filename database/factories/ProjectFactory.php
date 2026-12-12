<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ProjectStack;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $slug = fake()->unique()->slug(2);

        return [
            'user_id' => User::factory(),
            'name' => fake()->company(),
            'slug' => $slug,
            'repo' => 'adamhaley/'.$slug,
            'base_branch' => 'main',
            'production_url' => 'https://'.$slug.'.example.com',
            'stack' => ProjectStack::Laravel,
            'factory_enabled' => false,
        ];
    }
}
