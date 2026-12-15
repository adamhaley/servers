<?php

declare(strict_types=1);

namespace Tests\Models;

use App\Enums\OnboardingStepStatus;
use App\Enums\ProjectStack;
use App\Models\FactorySettings;
use App\Models\Project;
use Generator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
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

    /** @return Generator<string, array{array<string, mixed>, list<string>}> */
    public static function settingsChangeProvider(): Generator
    {
        yield 'who can see the preview' => [['preview_emails' => ['client@example.com']], ['preview_access']];
        yield 'the preview port' => [['preview_port' => 8450], ['preview_site', 'preview']];
        yield 'the preview address' => [['preview_url' => 'https://new-preview.adamhaley.com'], ['preview_site', 'preview']];
        yield 'something the worker reads itself' => [['planner_notes' => 'Plan whole passes.'], []];
    }

    /**
     * @param  array<string, mixed>  $change
     * @param  list<string>  $queued
     */
    #[Test]
    #[DataProvider('settingsChangeProvider')]
    public function it_queues_only_the_setup_a_settings_change_affects(array $change, array $queued): void
    {
        $project = Project::factory()->create(['factory_enabled' => true]);
        $project->onboardingSteps()->update(['status' => OnboardingStepStatus::Done]);

        $project->factorySettings->update($change);

        $this->assertSame($queued, $this->queuedSteps($project));
    }

    #[Test]
    public function it_queues_only_the_service_when_switched_off_or_on_again(): void
    {
        $project = Project::factory()->create(['factory_enabled' => true]);
        $project->onboardingSteps()->update(['status' => OnboardingStepStatus::Done]);

        $project->update(['factory_enabled' => false]);

        $this->assertSame(['service'], $this->queuedSteps($project));
    }

    /** @return list<string> */
    private function queuedSteps(Project $project): array
    {
        return $project->onboardingSteps()->where('status', OnboardingStepStatus::Pending)->toBase()->pluck('type')->all();
    }
}
