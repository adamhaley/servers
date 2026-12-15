<?php

declare(strict_types=1);

namespace Tests\Models;

use App\Enums\ProjectStack;
use App\Models\FactorySettings;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[CoversClass(Project::class)]
#[CoversClass(FactorySettings::class)]
class ProjectTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_starts_from_its_stacks_settings_and_the_next_free_port_when_switched_on(): void
    {
        FactorySettings::factory()->create(['preview_port' => 8404]);
        $project = Project::factory()->create(['slug' => 'example', 'stack' => ProjectStack::StaticSite]);

        $project->update(['factory_enabled' => true]);

        $settings = $project->factorySettings()->sole();
        $this->assertSame(8405, $settings->preview_port);
        $this->assertSame('https://example-preview.adamhaley.com', $settings->preview_url);
        $this->assertSame(['static-check .'], $settings->full_suite);
    }

    #[Test]
    public function it_keeps_its_settings_when_switched_off_and_on_again(): void
    {
        $project = Project::factory()->create(['factory_enabled' => true]);
        $project->factorySettings->update(['planner_notes' => 'Plan whole passes.']);

        $project->update(['factory_enabled' => false]);
        $project->update(['factory_enabled' => true]);

        $this->assertSame('Plan whole passes.', $project->factorySettings()->sole()->planner_notes);
    }
}
