<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\ProjectStack;
use App\Http\Resources\FactoryProjectResource;
use App\Models\Project;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Moves agent-supervisor's `projects/*.toml` into the app. The file is those projects as JSON,
 * keyed by name; from an agent-supervisor checkout:
 *
 *   python3 -c 'import json,pathlib,tomllib; print(json.dumps({p.stem: tomllib.loads(p.read_text())
 *     for p in pathlib.Path("projects").glob("*.toml")}))' > projects.json
 *
 * Nothing is saved unless every project reads back from the endpoint exactly as it came in.
 * Projects that exist keep their client, name and stack.
 */
#[Signature('app:import-factory-projects {file : JSON of the projects, keyed by name} {client : Email of the client new projects belong to}')]
#[Description('Import the agent worker\'s project files into the Software Factory')]
class ImportFactoryProjectsCommand extends Command
{
    public function handle(): int
    {
        $client = User::query()->where('email', $this->argument('client'))->first();

        if ($client === null) {
            $this->error('No client has that email.');

            return self::FAILURE;
        }

        /** @var array<string, array<string, array<string, mixed>>> $projects */
        $projects = File::json($this->argument('file'), JSON_THROW_ON_ERROR);

        DB::beginTransaction();

        $changed = [];
        foreach ($projects as $slug => $settings) {
            $saved = $this->import($slug, $settings, $client);
            $changed = [...$changed, ...$this->differences($slug, $settings, $saved)];
        }

        if ($changed !== []) {
            DB::rollBack();
            $this->error('Nothing imported. These settings would not read back the same:');
            $this->components->bulletList($changed);

            return self::FAILURE;
        }

        DB::commit();
        $this->info('Imported, and reads back the same: '.implode(', ', array_keys($projects)).'.');

        return self::SUCCESS;
    }

    /** @param array<string, array<string, mixed>> $settings */
    private function import(string $slug, array $settings, User $client): Project
    {
        $project = Project::query()->firstOrNew(['slug' => $slug], [
            'user_id' => $client->id,
            'name' => Str::headline($slug),
            'stack' => str_starts_with((string) data_get($settings, 'preview.up'), 'static-preview ')
                ? ProjectStack::StaticSite
                : ProjectStack::Laravel,
        ]);

        $project->fill([
            'repo' => Str::between((string) data_get($settings, 'project.push_remote'), ':', '.git'),
            'base_branch' => data_get($settings, 'project.base_branch'),
            'factory_enabled' => true,
        ])->save();

        $project->factorySettings()->sole()->update([
            ...Arr::only($settings['project'], ['copy_files', 'setup', 'full_suite', 'cleanup', 'acceptance_prefixes']),
            'acceptance_help' => data_get($settings, 'project.acceptance_help'),
            'conventions' => data_get($settings, 'project.conventions'),
            'planner_notes' => data_get($settings, 'project.planner_notes'),
            'mcp_servers' => $settings['mcp_servers'] ?? [],
            'preview_port' => (int) Str::match('/ up \S+ (\d+) /', (string) data_get($settings, 'preview.up')),
            'preview_url' => data_get($settings, 'preview.url'),
            'design_enabled' => (bool) data_get($settings, 'preview.contact_sheet', false),
        ]);

        return $project->refresh();
    }

    /**
     * @param  array<string, array<string, mixed>>  $settings
     * @return list<string> the settings the endpoint would return differently, such as `ahmedia: project.repo`
     */
    private function differences(string $slug, array $settings, Project $saved): array
    {
        $served = json_decode((new FactoryProjectResource($saved))->toJson(), true);
        $before = Arr::dot(['mcp_servers' => [], ...$settings]);
        $after = Arr::dot($served);

        return collect([...$before, ...$after])
            ->keys()
            ->reject(fn (string $key): bool => array_key_exists($key, $before)
                && array_key_exists($key, $after)
                && $before[$key] === $after[$key])
            ->map(fn (string $key): string => "{$slug}: {$key}")
            ->values()
            ->all();
    }
}
