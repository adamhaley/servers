<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\OnboardingStepStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The agent worker's report on one onboarding step. */
class UpdateOnboardingStepRequest extends FormRequest
{
    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(OnboardingStepStatus::class)->except(OnboardingStepStatus::Pending)],
            'note' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
