<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Domain\Projects\DTOs\CreateProjectDTO;
use App\Domain\Projects\DTOs\UpdateProjectDTO;
use App\Domain\Projects\Services\ProjectService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Projects\StoreProjectRequest;
use App\Http\Requests\Api\V1\Projects\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectController extends Controller
{
    public function __construct(private ProjectService $projectService) {}

    public function index(): AnonymousResourceCollection
    {
        $team = auth()->user()->currentTeam;

        $projects = $this->projectService->getProjectsByTeam($team->id);

        return ProjectResource::collection($projects);
    }

    public function store(StoreProjectRequest $request): JsonResponse
    {
        $team = auth()->user()->currentTeam;
        $dto  = CreateProjectDTO::fromRequest($request, $team->id, auth()->id());

        $project = $this->projectService->create($dto, $team);

        return (new ProjectResource($project))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Project $project): ProjectResource
    {
        return new ProjectResource($project->load(['owner', 'tasks']));
    }

    public function update(UpdateProjectRequest $request, Project $project): ProjectResource
    {
        $dto     = UpdateProjectDTO::fromRequest($request);
        $project = $this->projectService->update($project, $dto);

        return new ProjectResource($project);
    }

     public function archive(Project $project): ProjectResource
    {
        $project = $this->projectService->archive($project);

        return new ProjectResource($project);
    }

    public function destroy(Project $project): JsonResponse
    {
        $this->projectService->delete($project);

        return response()->json(null, 204);
    }
}
