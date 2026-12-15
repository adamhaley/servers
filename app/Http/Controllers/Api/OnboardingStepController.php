<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Enums\OnboardingStepStatus;
use App\Enums\OnboardingStepType;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOnboardingStepRequest;
use App\Http\Resources\OnboardingProjectResource;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/** The agent worker asks what to set up, does it, and reports each step here. */
class OnboardingStepController extends Controller
{
    /** Includes switched-off projects, so the worker stops only services it's told to stop. */
    public function index(): JsonResponse
    {
        $projects = Project::query()
            ->has('factorySettings')
            ->with(['factorySettings', 'onboardingSteps'])
            ->orderBy('slug')
            ->get()
            ->mapWithKeys(fn (Project $project): array => [$project->slug => new OnboardingProjectResource($project)]);

        return response()->json(['data' => (object) $projects->all()]);
    }

    /**
     * A result only counts while its step is Running: if the settings changed meanwhile, the step
     * is Pending again and the worker redoes it.
     */
    public function update(UpdateOnboardingStepRequest $request, Project $project, OnboardingStepType $type): Response
    {
        $step = $project->onboardingSteps()->where('type', $type);

        if ($request->enum('status', OnboardingStepStatus::class) !== OnboardingStepStatus::Running) {
            $step->where('status', OnboardingStepStatus::Running);
        }

        $updated = $step->update($request->safe(['status']) + ['note' => $request->validated('note')]);

        return response()->noContent($updated > 0 ? Response::HTTP_NO_CONTENT : Response::HTTP_CONFLICT);
    }
}
