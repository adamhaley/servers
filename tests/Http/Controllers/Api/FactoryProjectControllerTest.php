<?php

declare(strict_types=1);

namespace Tests\Http\Controllers\Api;

use App\Enums\ProjectStack;
use App\Http\Controllers\Api\FactoryProjectController;
use App\Http\Middleware\EnsureFactoryToken;
use App\Http\Resources\FactoryProjectResource;
use App\Models\Project;
use Generator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[CoversClass(FactoryProjectController::class)]
#[CoversClass(FactoryProjectResource::class)]
#[CoversClass(EnsureFactoryToken::class)]
class FactoryProjectControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['factory.token' => 'worker-token']);
    }

    /** @return Generator<string, array{?string, ?string}> */
    public static function refusedTokenProvider(): Generator
    {
        yield 'no token sent' => ['worker-token', null];
        yield 'wrong token' => ['worker-token', 'guess'];
        yield 'none configured, none sent' => [null, null];
        yield 'none configured, empty one sent' => ['', ''];
    }

    #[Test]
    #[DataProvider('refusedTokenProvider')]
    public function it_returns_401_without_the_workers_token(?string $configured, ?string $sent): void
    {
        config(['factory.token' => $configured]);

        $this->withHeaders($sent === null ? [] : ['Authorization' => "Bearer {$sent}"])
            ->getJson(route('api.factory.projects.index'))
            ->assertUnauthorized();
    }

    #[Test]
    public function it_returns_a_laravel_projects_settings_as_the_worker_reads_them(): void
    {
        $project = Project::factory()->create([
            'slug' => 'example',
            'repo' => 'adamhaley/example-site',
            'base_branch' => 'master',
            'factory_enabled' => true,
        ]);
        $project->factorySettings->update([
            'conventions' => "Follow CLAUDE.md.\n",
            'acceptance_help' => null,
            'design_enabled' => true,
        ]);

        $this->withToken('worker-token')
            ->getJson(route('api.factory.projects.index'))
            ->assertOk()
            ->assertExactJson(['data' => ['example' => [
                'project' => [
                    'repo' => '~/work/agent/example/repo',
                    'base_branch' => 'master',
                    'fetch' => true,
                    'push_remote' => 'github-agent:adamhaley/example-site.git',
                    'copy_files' => ['vendor'],
                    'setup' => [],
                    'full_suite' => ['laravel-test . --compact'],
                    'cleanup' => ['laravel-test --remove {name}'],
                    'acceptance_prefixes' => ['laravel-test .'],
                    'conventions' => "Follow CLAUDE.md.\n",
                ],
                'preview' => [
                    'url' => 'https://example-preview.adamhaley.com',
                    'up' => 'laravel-preview up example 8401 {dir} {url}',
                    'down' => 'laravel-preview down example',
                    'root' => 'design',
                    'root_path' => 'design',
                    'contact_sheet' => true,
                ],
                'mcp_servers' => ['laravel-boost' => [
                    'command' => 'php',
                    'args' => ['artisan', 'boost:mcp'],
                    'env' => ['APP_ENV' => 'local', 'DB_CONNECTION' => 'mysql'],
                    'read_only_tools' => ['search-docs', 'application-info', 'database-schema'],
                ]],
            ]]]);
    }

    #[Test]
    public function it_returns_empty_mcp_servers_as_an_object(): void
    {
        Project::factory()->create(['slug' => 'example', 'stack' => ProjectStack::StaticSite, 'factory_enabled' => true]);

        $response = $this->withToken('worker-token')->getJson(route('api.factory.projects.index'));

        $this->assertStringContainsString('"mcp_servers":{}', $response->getContent());
    }

    #[Test]
    public function it_leaves_out_projects_that_are_switched_off(): void
    {
        $project = Project::factory()->create(['factory_enabled' => true]);
        $project->update(['factory_enabled' => false]);

        $response = $this->withToken('worker-token')->getJson(route('api.factory.projects.index'));

        $this->assertSame('{"data":{}}', $response->getContent());
    }
}
