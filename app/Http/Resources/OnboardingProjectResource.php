<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\OnboardingStep;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * What the agent worker needs to set a project up, and where each step stands.
 *
 * @mixin Project
 */
class OnboardingProjectResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $settings = $this->factorySettings;

        return [
            'enabled' => $this->factory_enabled,
            'repo' => $this->repo,
            'base_branch' => $this->base_branch,
            'preview_host' => parse_url($settings->preview_url, PHP_URL_HOST),
            'preview_port' => $settings->preview_port,
            'preview_emails' => $settings->preview_emails,
            'full_suite' => $settings->full_suite,
            'cleanup' => $settings->cleanup,
            'steps' => (object) $this->onboardingSteps
                ->mapWithKeys(fn (OnboardingStep $step): array => [$step->type->value => $step->status->value])
                ->all(),
        ];
    }
}
