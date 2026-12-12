<?php

declare(strict_types=1);

namespace Tests\Filament\Resources;

use App\Filament\Resources\Packages\PackageResource;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\ProjectResource;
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
}
