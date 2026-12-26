<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        $projects = Project::with('workspace')->orderBy('name')->get();

        return response()->json(['data' => $projects]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'workspace_id' => ['required', 'exists:workspaces,id'],
            'name' => ['required', 'string', 'max:255'],
            'key' => ['required', 'string', 'max:10', 'alpha_num'],
            'description' => ['nullable', 'string'],
        ]);

        $project = Project::create([
            'workspace_id' => $validated['workspace_id'],
            'name' => $validated['name'],
            'key' => strtoupper($validated['key']),
            'description' => $validated['description'] ?? null,
        ]);

        // Seed default Kanban columns for new projects
        $defaults = [
            ['name' => 'Backlog', 'slug' => 'backlog', 'color' => '#64748b', 'position' => 0],
            ['name' => 'To Do', 'slug' => 'todo', 'color' => '#3b82f6', 'position' => 1],
            ['name' => 'In Progress', 'slug' => 'in-progress', 'color' => '#f59e0b', 'position' => 2],
            ['name' => 'Review', 'slug' => 'review', 'color' => '#8b5cf6', 'position' => 3],
            ['name' => 'Done', 'slug' => 'done', 'color' => '#10b981', 'position' => 4],
        ];
        $project->columns()->createMany($defaults);

        return response()->json(['data' => $project->load('columns')], 201);
    }

    public function board(Project $project): JsonResponse
    {
        $columns = $project->columns()
            ->with(['tickets' => fn ($query) => $query->with('assignee:id,name,email')->orderBy('position')])
            ->get();

        return response()->json([
            'project' => $project,
            'columns' => $columns,
        ]);
    }
}
