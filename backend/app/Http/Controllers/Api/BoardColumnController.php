<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BoardColumn;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BoardColumnController extends Controller
{
    public function store(Request $request, Project $project): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:20'],
            'position' => ['nullable', 'integer', 'min:0'],
        ]);

        $position = $validated['position'] ?? ($project->columns()->max('position') ?? -1) + 1;

        $column = $project->columns()->create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'color' => $validated['color'] ?? '#64748b',
            'position' => $position,
        ]);

        return response()->json(['data' => $column], 201);
    }

    public function update(Request $request, BoardColumn $boardColumn): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:100'],
            'color' => ['sometimes', 'string', 'max:20'],
            'position' => ['sometimes', 'integer', 'min:0'],
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $boardColumn->update($validated);

        return response()->json(['data' => $boardColumn->fresh()]);
    }

    public function destroy(BoardColumn $boardColumn): JsonResponse
    {
        $boardColumn->delete();

        return response()->json(null, 204);
    }
}
