<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\OnboardingStepStatus;
use App\Enums\OnboardingStepType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One step of setting a project up on the agent worker, as the worker last reported it. */
class OnboardingStep extends Model
{
    protected $guarded = [];

    /** @return BelongsTo<Project, $this> */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function runAgain(): void
    {
        $this->update(['status' => OnboardingStepStatus::Pending, 'note' => null]);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'type' => OnboardingStepType::class,
            'status' => OnboardingStepStatus::class,
        ];
    }
}
