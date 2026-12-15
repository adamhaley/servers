<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\TranslatesLabels;
use Filament\Support\Contracts\HasLabel;

/**
 * What a project is built with. It picks the scripts in the agent worker's `sandbox/bin` that
 * test and preview the project, and the factory settings a new project starts from.
 */
enum ProjectStack: string implements HasLabel
{
    use TranslatesLabels;

    case Laravel = 'laravel';
    case StaticSite = 'static_site';

    /** The worker fills in {dir} (the plan's worktree) and {url}. */
    public function previewUpCommand(string $slug, int $port): string
    {
        return match ($this) {
            self::Laravel => "laravel-preview up {$slug} {$port} {dir} {url}",
            self::StaticSite => "static-preview up {$slug} {$port} {dir}",
        };
    }

    public function previewDownCommand(string $slug): string
    {
        return match ($this) {
            self::Laravel => "laravel-preview down {$slug}",
            self::StaticSite => "static-preview down {$slug}",
        };
    }

    /** @return array<string, mixed> `FactorySettings` attributes, without its preview address */
    public function factoryDefaults(): array
    {
        return match ($this) {
            self::Laravel => [
                'copy_files' => ['vendor'],
                'setup' => [],
                'full_suite' => ['laravel-test . --compact'],
                'cleanup' => ['laravel-test --remove {name}'],
                'acceptance_prefixes' => ['laravel-test .'],
                'acceptance_help' => null,
                'conventions' => <<<'TEXT'
                    Follow AGENTS.md and CLAUDE.md. Run tests only with `laravel-test .` (never bare
                    `php artisan test`: the host PHP has no test MySQL). Tests never call outside services
                    for real: use fakes. Never add real people's data to the repo, seeders or tests.
                    Don't add tests that forbid design choices beyond what the plan asks for.

                    TEXT,
                'planner_notes' => null,
                'mcp_servers' => [
                    'laravel-boost' => [
                        'command' => 'php',
                        'args' => ['artisan', 'boost:mcp'],
                        'env' => ['APP_ENV' => 'local', 'DB_CONNECTION' => 'mysql'],
                        'read_only_tools' => ['search-docs', 'application-info', 'database-schema'],
                    ],
                ],
            ],
            self::StaticSite => [
                'copy_files' => [],
                'setup' => [],
                'full_suite' => ['static-check .'],
                'cleanup' => [],
                'acceptance_prefixes' => ['static-check'],
                'acceptance_help' => <<<'TEXT'
                    static-check has exactly two forms: `static-check .` (links, assets and JSON) and
                    `static-check contains <file> '<text>' ['<text>' ...]`, which passes only if the file
                    contains every text verbatim. Since `<` and `>` aren't allowed, match visible text or
                    attribute values, not tags.

                    TEXT,
                'conventions' => <<<'TEXT'
                    Follow CLAUDE.md. Plain HTML, CSS and JavaScript with no build step, so don't add one.
                    Check with `static-check .`; visual changes are reviewed on the preview.

                    TEXT,
                'planner_notes' => null,
                'mcp_servers' => [],
            ],
        };
    }
}
