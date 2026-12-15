<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\TranslatesLabels;
use Filament\Support\Contracts\HasLabel;

/**
 * What the agent worker sets up for a project, in order. The worker does each one itself
 * (agent-supervisor's `deploy/onboard/onboard.py`, which uses the same values).
 */
enum OnboardingStepType: string implements HasLabel
{
    use TranslatesLabels;

    case Clone = 'clone';
    case GithubAccess = 'github_access';
    case PreviewSite = 'preview_site';
    case PreviewAccess = 'preview_access';
    case Suite = 'suite';
    case Preview = 'preview';
    case Service = 'service';
}
