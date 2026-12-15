<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\OnboardingStepType;
use Database\Factories\FactorySettingsFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * How the agent worker builds, checks and previews a project. Whatever follows from the project
 * itself (clone path, push remote, preview commands) is worked out in `FactoryProjectResource`.
 */
class FactorySettings extends Model
{
    /** @use HasFactory<FactorySettingsFactory> */
    use HasFactory;

    protected $guarded = [];

    /** @return BelongsTo<Project, $this> */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    protected static function booted(): void
    {
        static::updated(function (FactorySettings $settings): void {
            if ($settings->wasChanged(['preview_url', 'preview_port'])) {
                $settings->project->queueOnboarding(OnboardingStepType::PreviewSite, OnboardingStepType::Preview);
            }

            if ($settings->wasChanged('preview_emails')) {
                $settings->project->queueOnboarding(OnboardingStepType::PreviewAccess);
            }
        });
    }

    public static function nextPreviewPort(): int
    {
        $highest = self::query()->max('preview_port');

        return $highest === null ? (int) config('factory.first_preview_port') : (int) $highest + 1;
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'copy_files' => 'array',
            'setup' => 'array',
            'full_suite' => 'array',
            'cleanup' => 'array',
            'acceptance_prefixes' => 'array',
            'mcp_servers' => 'array',
            'preview_emails' => 'array',
            'preview_port' => 'integer',
            'design_enabled' => 'boolean',
        ];
    }
}
