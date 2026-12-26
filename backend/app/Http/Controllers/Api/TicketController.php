<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BoardColumn;
use App\Models\Project;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Ticket::with(['assignee:id,name,email', 'column:id,name,slug'])
            ->orderBy('position');

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->integer('project_id'));
        }

        if ($request->filled('board_column_id')) {
            $query->where('board_column_id', $request->integer('board_column_id'));
        }

        return response()->json(['data' => $query->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'board_column_id' => ['required', 'exists:board_columns,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'issue_type' => ['sometimes', Rule::in(Ticket::ISSUE_TYPES)],
            'priority' => ['sometimes', Rule::in(Ticket::PRIORITIES)],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'metadata' => ['nullable', 'array'],
        ]);

        $project = Project::findOrFail($validated['project_id']);
        $nextNumber = $project->tickets()->count() + 101;
        $nextPosition = (Ticket::where('board_column_id', $validated['board_column_id'])->max('position') ?? -1) + 1;

        // Ensure unique ticket key even if tickets were previously deleted
        while (Ticket::where('key', "{$project->key}-{$nextNumber}")->exists()) {
            $nextNumber++;
        }

        $ticket = Ticket::create([
            'project_id' => $project->id,
            'board_column_id' => $validated['board_column_id'],
            'key' => "{$project->key}-{$nextNumber}",
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'issue_type' => $validated['issue_type'] ?? 'task',
            'priority' => $validated['priority'] ?? 'medium',
            'position' => $nextPosition,
            'assignee_id' => $validated['assignee_id'] ?? null,
            'reporter_id' => $request->user()?->id,
            'metadata' => $validated['metadata'] ?? [],
        ]);

        return response()->json([
            'data' => $ticket->load('assignee:id,name,email'),
        ], 201);
    }

    public function show(Ticket $ticket): JsonResponse
    {
        return response()->json([
            'data' => $ticket->load(['assignee:id,name,email', 'reporter:id,name,email', 'column:id,name,slug']),
        ]);
    }

    public function update(Request $request, Ticket $ticket): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'issue_type' => ['sometimes', Rule::in(Ticket::ISSUE_TYPES)],
            'priority' => ['sometimes', Rule::in(Ticket::PRIORITIES)],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'metadata' => ['nullable', 'array'],
        ]);

        $ticket->update($validated);

        return response()->json([
            'data' => $ticket->fresh()->load('assignee:id,name,email'),
        ]);
    }

    public function move(Request $request, Ticket $ticket): JsonResponse
    {
        $validated = $request->validate([
            'board_column_id' => ['required', 'exists:board_columns,id'],
            'position' => ['required', 'integer', 'min:0'],
        ]);

        $targetColumn = BoardColumn::findOrFail($validated['board_column_id']);

        DB::transaction(function () use ($ticket, $targetColumn, $validated) {
            $sourceColumnId = $ticket->board_column_id;

            $ticket->update([
                'board_column_id' => $targetColumn->id,
                'project_id' => $targetColumn->project_id,
            ]);

            $targetTickets = Ticket::where('board_column_id', $targetColumn->id)
                ->where('id', '!=', $ticket->id)
                ->orderBy('position')
                ->get()
                ->values();

            $insertAt = min($validated['position'], $targetTickets->count());
            $targetTickets->splice($insertAt, 0, [$ticket]);

            foreach ($targetTickets as $index => $item) {
                $item->update(['position' => $index]);
            }

            if ($sourceColumnId !== $targetColumn->id) {
                $sourceTickets = Ticket::where('board_column_id', $sourceColumnId)
                    ->orderBy('position')
                    ->get()
                    ->values();

                foreach ($sourceTickets as $index => $item) {
                    $item->update(['position' => $index]);
                }
            }
        });

        return response()->json([
            'data' => $ticket->fresh()->load('assignee:id,name,email'),
        ]);
    }

    public function destroy(Ticket $ticket): JsonResponse
    {
        $ticket->delete();

        return response()->json(null, 204);
    }
}
