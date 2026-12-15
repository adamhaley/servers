<?php

use App\Enums\OnboardingStepStatus;
use App\Enums\OnboardingStepType;
use App\Enums\PageTemplate;
use App\Enums\ProjectStack;

return [
    OnboardingStepStatus::class => [
        'pending' => 'Queued',
        'running' => 'Running',
        'waiting_on_person' => 'Waiting on you',
        'done' => 'Done',
        'failed' => 'Failed',
    ],
    OnboardingStepType::class => [
        'clone' => 'Clone the repository',
        'github_access' => 'GitHub access',
        'preview_site' => 'Preview address',
        'preview_access' => 'Who can see the preview',
        'suite' => 'Tests pass on the base branch',
        'preview' => 'Preview running',
        'service' => 'Agent service',
    ],
    PageTemplate::class => [
        'home' => 'Home',
        'standard' => 'Standard',
        'service' => 'Service',
        'contact' => 'Contact',
        'faq' => 'FAQ',
    ],
    ProjectStack::class => [
        'laravel' => 'Laravel',
        'static_site' => 'Static site',
    ],
];
