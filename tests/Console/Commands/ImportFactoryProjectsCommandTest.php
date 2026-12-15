<?php

declare(strict_types=1);

namespace Tests\Console\Commands;

use App\Console\Commands\ImportFactoryProjectsCommand;
use App\Enums\ProjectStack;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[CoversClass(ImportFactoryProjectsCommand::class)]
class ImportFactoryProjectsCommandTest extends TestCase
{
    use RefreshDatabase;

    private string $file;

    protected function setUp(): void
    {
        parent::setUp();

        $this->file = (string) tempnam(sys_get_temp_dir(), 'factory');
        $this->beforeApplicationDestroyed(fn (): bool => unlink($this->file));
    }

    #[Test]
    public function it_imports_a_new_project_for_the_client(): void
    {
        $client = User::factory()->create(['email' => 'adam@example.com']);
        $this->writeProjects(['coaching-site' => $this->staticSite()]);

        $this->artisan('app:import-factory-projects', ['file' => $this->file, 'client' => 'adam@example.com'])
            ->assertSuccessful();

        $project = Project::query()->with('factorySettings')->sole();
        $this->assertSame($client->id, $project->user_id);
        $this->assertSame('Coaching Site', $project->name);
        $this->assertSame('adamhaley/coaching', $project->repo);
        $this->assertSame(ProjectStack::StaticSite, $project->stack);
        $this->assertTrue($project->factory_enabled);
        $this->assertSame(8402, $project->factorySettings->preview_port);
        $this->assertSame("Follow CLAUDE.md.\n", $project->factorySettings->conventions);
    }

    #[Test]
    public function it_keeps_an_existing_projects_client_and_name(): void
    {
        $project = Project::factory()->create(['slug' => 'coaching-site', 'name' => 'Coaching', 'stack' => ProjectStack::StaticSite]);
        User::factory()->create(['email' => 'adam@example.com']);
        $this->writeProjects(['coaching-site' => $this->staticSite()]);

        $this->artisan('app:import-factory-projects', ['file' => $this->file, 'client' => 'adam@example.com'])
            ->assertSuccessful();

        $imported = Project::query()->sole();
        $this->assertSame([$project->user_id, 'Coaching', 'master'], [$imported->user_id, $imported->name, $imported->base_branch]);
    }

    #[Test]
    public function it_saves_nothing_when_a_setting_would_not_read_back_the_same(): void
    {
        User::factory()->create(['email' => 'adam@example.com']);
        $unsupported = $this->staticSite('other-site', 8403);
        $unsupported['project']['test_dirs'] = ['checks/'];
        $this->writeProjects(['coaching-site' => $this->staticSite(), 'other-site' => $unsupported]);

        $this->artisan('app:import-factory-projects', ['file' => $this->file, 'client' => 'adam@example.com'])
            ->expectsOutputToContain('other-site: project.test_dirs')
            ->assertFailed();

        $this->assertDatabaseCount('projects', 0);
    }

    #[Test]
    public function it_fails_for_an_unknown_client(): void
    {
        $this->writeProjects(['coaching-site' => $this->staticSite()]);

        $this->artisan('app:import-factory-projects', ['file' => $this->file, 'client' => 'nobody@example.com'])
            ->assertFailed();
    }

    /** @param array<string, mixed> $projects */
    private function writeProjects(array $projects): void
    {
        file_put_contents($this->file, json_encode($projects));
    }

    /** @return array<string, array<string, mixed>> */
    private function staticSite(string $slug = 'coaching-site', int $port = 8402): array
    {
        return [
            'project' => [
                'repo' => "~/work/agent/{$slug}/repo",
                'base_branch' => 'master',
                'fetch' => true,
                'push_remote' => 'github-agent:adamhaley/coaching.git',
                'copy_files' => [],
                'setup' => [],
                'full_suite' => ['static-check .'],
                'cleanup' => [],
                'acceptance_prefixes' => ['static-check'],
                'conventions' => "Follow CLAUDE.md.\n",
            ],
            'preview' => [
                'url' => 'https://coaching-preview.example.com',
                'up' => "static-preview up {$slug} {$port} {dir}",
                'down' => "static-preview down {$slug}",
            ],
        ];
    }
}
