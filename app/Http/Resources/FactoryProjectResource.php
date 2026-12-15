<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * One project's settings in the shape of agent-supervisor's `projects/<name>.toml`.
 *
 * @mixin Project
 */
class FactoryProjectResource extends JsonResource
{
    private const string DESIGN_FOLDER = 'design';

    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $settings = $this->factorySettings;

        return [
            'project' => [
                'repo' => "~/work/agent/{$this->slug}/repo",
                'base_branch' => $this->base_branch,
                'fetch' => true,
                'push_remote' => "github-agent:{$this->repo}.git",
                'copy_files' => $settings->copy_files,
                'setup' => $settings->setup,
                'full_suite' => $settings->full_suite,
                'cleanup' => $settings->cleanup,
                'acceptance_prefixes' => $settings->acceptance_prefixes,
                ...array_filter([
                    'acceptance_help' => $settings->acceptance_help,
                    'conventions' => $settings->conventions,
                    'planner_notes' => $settings->planner_notes,
                ], filled(...)),
            ],
            'preview' => [
                'url' => $settings->preview_url,
                'up' => $this->stack->previewUpCommand($this->slug, $settings->preview_port),
                'down' => $this->stack->previewDownCommand($this->slug),
                ...$settings->design_enabled ? [
                    'root' => self::DESIGN_FOLDER,
                    'root_path' => self::DESIGN_FOLDER,
                    'contact_sheet' => true,
                ] : [],
            ],
            // An object even when empty; an empty list inside a server is left out, since PHP
            // can't tell it from an empty table.
            'mcp_servers' => (object) array_map(array_filter(...), $settings->mcp_servers),
        ];
    }
}
