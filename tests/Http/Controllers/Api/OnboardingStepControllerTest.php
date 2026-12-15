<?php

declare(strict_types=1);

namespace Tests\Http\Controllers\Api;

use App\Enums\OnboardingStepStatus;
use App\Enums\OnboardingStepType;
use App\Http\Controllers\Api\OnboardingStepController;
use App\Http\Requests\UpdateOnboardingStepRequest;
use App\Http\Resources\OnboardingProjectResource;
use App\Models\OnboardingStep;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

#[CoversClass(OnboardingStepController::class)]
#[CoversClass(OnboardingProjectResource::class)]
#[CoversClass(UpdateOnboardingStepRequest::class)]
class OnboardingStepControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['factory.token' => 'worker-token']);
    }

    #[Test]
    public function it_returns_401_without_the_workers_token(): void
    {
        Project::factory()->create(['slug' => 'example', 'factory_enabled' => true]);

        $this->getJson(route('api.factory.onboarding.index'))->assertUnauthorized();
        $this->putJson(route('api.factory.onboarding.update', ['example', 'clone']), ['status' => 'running'])->assertUnauthorized();
    }

    #[Test]
    public function it_returns_what_the_worker_needs_and_where_each_step_stands(): void
    {
        $project = Project::factory()->create(['slug' => 'example', 'repo' => 'adamhaley/example', 'factory_enabled' => true]);
        $project->factorySettings->update(['preview_emails' => ['client@example.com']]);
        $this->step($project, OnboardingStepType::Clone)->update(['status' => OnboardingStepStatus::Done]);
        Project::factory()->create();

        $this->withToken('worker-token')
            ->getJson(route('api.factory.onboarding.index'))
            ->assertOk()
            ->assertExactJson(['data' => ['example' => [
                'enabled' => true,
                'repo' => 'adamhaley/example',
                'base_branch' => 'main',
                'preview_host' => 'example-preview.adamhaley.com',
                'preview_port' => 8401,
                'preview_emails' => ['client@example.com'],
                'full_suite' => ['laravel-test . --compact'],
                'cleanup' => ['laravel-test --remove {name}'],
                'steps' => [
                    'clone' => 'done',
                    'github_access' => 'pending',
                    'preview_site' => 'pending',
                    'preview_access' => 'pending',
                    'suite' => 'pending',
                    'preview' => 'pending',
                    'service' => 'pending',
                ],
            ]]]);
    }

    #[Test]
    public function it_records_the_result_of_a_running_step(): void
    {
        $project = Project::factory()->create(['slug' => 'example', 'factory_enabled' => true]);

        $this->report('example', 'running')->assertNoContent();
        $this->report('example', 'failed', 'Permission denied')->assertNoContent();

        $step = $this->step($project, OnboardingStepType::Clone);
        $this->assertSame([OnboardingStepStatus::Failed, 'Permission denied'], [$step->status, $step->note]);
    }

    #[Test]
    public function it_returns_409_for_a_result_when_the_step_was_queued_again_meanwhile(): void
    {
        $project = Project::factory()->create(['slug' => 'example', 'factory_enabled' => true]);
        $this->report('example', 'running');
        $this->step($project, OnboardingStepType::Clone)->runAgain();

        $this->report('example', 'done')->assertConflict();

        $this->assertSame(OnboardingStepStatus::Pending, $this->step($project, OnboardingStepType::Clone)->status);
    }

    #[Test]
    #[TestWith(['pending'])]
    #[TestWith(['finished'])]
    #[TestWith([null])]
    public function it_returns_422_for_a_status_the_worker_cannot_report(?string $status): void
    {
        Project::factory()->create(['slug' => 'example', 'factory_enabled' => true]);

        $this->report('example', $status)->assertJsonValidationErrorFor('status');
    }

    private function report(string $slug, ?string $status, ?string $note = null): TestResponse
    {
        return $this->withToken('worker-token')
            ->putJson(route('api.factory.onboarding.update', [$slug, 'clone']), ['status' => $status, 'note' => $note]);
    }

    private function step(Project $project, OnboardingStepType $type): OnboardingStep
    {
        return $project->onboardingSteps()->where('type', $type)->sole();
    }
}
