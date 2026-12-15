<?php

declare(strict_types=1);

namespace Tests\Filament\Resources;

use App\Enums\OnboardingStepStatus;
use App\Filament\Resources\Packages\PackageResource;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Resources\Projects\RelationManagers\OnboardingStepsRelationManager;
use App\Filament\Resources\Users\UserResource;
use App\Models\Package;
use App\Models\Project;
use App\Models\User;
use Generator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[CoversClass(UserResource::class)]
#[CoversClass(ProjectResource::class)]
#[CoversClass(PackageResource::class)]
class AdminResourcesTest extends TestCase
{
    use RefreshDatabase;

    /** @return Generator<string, array{class-string, string}> */
    public static function resourcePageProvider(): Generator
    {
        foreach ([UserResource::class, ProjectResource::class, PackageResource::class] as $resource) {
            yield class_basename($resource).' list' => [$resource, 'index'];
            yield class_basename($resource).' create' => [$resource, 'create'];
        }
    }

    #[Test]
    #[DataProvider('resourcePageProvider')]
    public function it_shows_each_resource_page_to_the_admin(string $resource, string $page): void
    {
        Project::factory()->create();
        Package::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->get($resource::getUrl($page))
            ->assertOk();
    }

    #[Test]
    public function it_keeps_clients_out_of_the_admin(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(ProjectResource::getUrl('index'))
            ->assertForbidden();
    }

    #[Test]
    public function it_creates_a_project_for_a_client(): void
    {
        $client = User::factory()->create();
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateProject::class)
            ->fillForm([
                'user_id' => $client->id,
                'name' => 'Monk Magazine',
                'slug' => 'monkmagazine',
                'repo' => 'adamhaley/monkmagazine',
                'base_branch' => 'main',
                'stack' => 'laravel',
                'factory_enabled' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('projects', ['user_id' => $client->id, 'slug' => 'monkmagazine', 'factory_enabled' => true]);
    }

    #[Test]
    public function it_saves_a_projects_factory_settings_unchanged_apart_from_the_edit(): void
    {
        $project = Project::factory()->create(['factory_enabled' => true]);
        $before = $project->factorySettings->refresh();
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(EditProject::class, ['record' => $project->id])
            ->fillForm(['factorySettings.planner_notes' => 'Plan whole passes.'])
            ->call('save')
            ->assertHasNoFormErrors();

        $after = $project->factorySettings()->sole();
        $this->assertSame('Plan whole passes.', $after->planner_notes);
        $this->assertEquals($before->except(['planner_notes', 'updated_at']), $after->except(['planner_notes', 'updated_at']));
    }

    #[Test]
    public function it_refuses_a_preview_port_another_project_uses(): void
    {
        Project::factory()->create(['factory_enabled' => true]);
        $project = Project::factory()->create(['factory_enabled' => true]);
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(EditProject::class, ['record' => $project->id])
            ->fillForm(['factorySettings.preview_port' => 8401])
            ->call('save')
            ->assertHasFormErrors(['factorySettings.preview_port' => 'unique']);
    }

    #[Test]
    public function it_queues_a_failed_setup_step_to_run_again(): void
    {
        $project = Project::factory()->create(['factory_enabled' => true]);
        $step = $project->onboardingSteps()->firstOrFail();
        $step->update(['status' => OnboardingStepStatus::Failed, 'note' => 'Permission denied']);
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(OnboardingStepsRelationManager::class, ['ownerRecord' => $project, 'pageClass' => EditProject::class])
            ->assertSee('Permission denied')
            ->callTableAction('runAgain', $step);

        $this->assertSame(OnboardingStepStatus::Pending, $step->refresh()->status);
    }

    #[Test]
    public function it_refuses_a_preview_email_that_is_not_an_email(): void
    {
        $project = Project::factory()->create(['factory_enabled' => true]);
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(EditProject::class, ['record' => $project->id])
            ->fillForm(['factorySettings.preview_emails' => ["client@example.com\nRequire all granted"]])
            ->call('save')
            ->assertHasFormErrors();

        $this->assertSame([], $project->factorySettings->refresh()->preview_emails);
    }
}
