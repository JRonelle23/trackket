<?php

namespace Tests\Feature;

use App\Models\BoardColumn;
use App\Models\Project;
use App\Models\Ticket;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackketApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_returns_ok(): void
    {
        $response = $this->getJson('/api/health');

        $response->assertOk()
            ->assertJson([
                'status' => 'ok',
                'service' => 'trackket-api',
            ])
            ->assertJsonStructure(['status', 'service', 'timestamp']);
    }

    public function test_sanctum_protected_user_route_requires_authentication(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_seeded_workspaces_and_project_board_can_be_fetched(): void
    {
        $this->seed(DatabaseSeeder::class);

        $workspacesResponse = $this->getJson('/api/workspaces');
        $workspacesResponse->assertOk()
            ->assertJsonCount(2, 'data');

        $project = Project::where('key', 'TRK')->firstOrFail();

        $boardResponse = $this->getJson("/api/projects/{$project->id}/board");
        $boardResponse->assertOk()
            ->assertJsonPath('project.key', 'TRK')
            ->assertJsonCount(5, 'columns');
    }

    public function test_ticket_can_be_created_with_metadata_and_moved_between_columns(): void
    {
        $this->seed(DatabaseSeeder::class);

        $project = Project::where('key', 'TRK')->firstOrFail();
        $todoColumn = BoardColumn::where('project_id', $project->id)->where('slug', 'todo')->firstOrFail();
        $doneColumn = BoardColumn::where('project_id', $project->id)->where('slug', 'done')->firstOrFail();

        $createResponse = $this->postJson('/api/tickets', [
            'project_id' => $project->id,
            'board_column_id' => $todoColumn->id,
            'title' => 'Add webhook notifications for ticket updates',
            'issue_type' => 'story',
            'priority' => 'high',
            'metadata' => [
                'labels' => ['webhooks', 'backend'],
                'story_points' => 5,
            ],
        ]);

        $createResponse->assertCreated()
            ->assertJsonPath('data.issue_type', 'story')
            ->assertJsonPath('data.priority', 'high')
            ->assertJsonPath('data.metadata.story_points', 5);

        $ticketId = $createResponse->json('data.id');

        $moveResponse = $this->patchJson("/api/tickets/{$ticketId}/move", [
            'board_column_id' => $doneColumn->id,
            'position' => 0,
        ]);

        $moveResponse->assertOk()
            ->assertJsonPath('data.board_column_id', $doneColumn->id)
            ->assertJsonPath('data.position', 0);

        $this->assertDatabaseHas('tickets', [
            'id' => $ticketId,
            'board_column_id' => $doneColumn->id,
            'position' => 0,
        ]);

        $this->assertGreaterThanOrEqual(2, Ticket::where('board_column_id', $doneColumn->id)->count());
    }
}
