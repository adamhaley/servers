<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FactoryProjectResource;
use App\Models\Project;
use Illuminate\Http\JsonResponse;

/**
 * The agent worker's project list: every project in the Software Factory, keyed by slug, so one
 * request gives it the names and the settings together.
 */
class FactoryProjectController extends Controller
{
    public function index(): JsonResponse
    {
        $projects = Project::query()
            ->where('factory_enabled', true)
            ->with('factorySettings')
            ->orderBy('slug')
            ->get()
            ->mapWithKeys(fn (Project $project): array => [$project->slug => new FactoryProjectResource($project)]);

        return response()->json(['data' => (object) $projects->all()]);
    }
}
