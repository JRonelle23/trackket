<?php

namespace Database\Seeders;

use App\Models\BoardColumn;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $alex = User::firstOrCreate(
            ['email' => 'alex@trackket.local'],
            ['name' => 'Alex Rivera', 'password' => 'password']
        );

        $sam = User::firstOrCreate(
            ['email' => 'sam@trackket.local'],
            ['name' => 'Sam Chen', 'password' => 'password']
        );

        $jordan = User::firstOrCreate(
            ['email' => 'jordan@trackket.local'],
            ['name' => 'Jordan Lee', 'password' => 'password']
        );

        $acme = Workspace::firstOrCreate(
            ['slug' => 'acme-product'],
            [
                'name' => 'Acme Product Org',
                'description' => 'Core product & work OS initiatives.',
                'owner_id' => $alex->id,
            ]
        );

        $platform = Workspace::firstOrCreate(
            ['slug' => 'platform-eng'],
            [
                'name' => 'Platform Engineering',
                'description' => 'Infrastructure, DevOps, and reliability.',
                'owner_id' => $sam->id,
            ]
        );

        $coreProject = Project::firstOrCreate(
            ['workspace_id' => $acme->id, 'key' => 'TRK'],
            [
                'name' => 'Trackket Core OS',
                'description' => 'Unified Kanban & agile issue tracking engine.',
            ]
        );

        $mobileProject = Project::firstOrCreate(
            ['workspace_id' => $acme->id, 'key' => 'MOB'],
            [
                'name' => 'Mobile Companion',
                'description' => 'iOS & Android field client.',
            ]
        );

        $infraProject = Project::firstOrCreate(
            ['workspace_id' => $platform->id, 'key' => 'INF'],
            [
                'name' => 'Cloud Infrastructure',
                'description' => 'Docker, CI/CD, and observability.',
            ]
        );

        $defaultColumns = [
            ['name' => 'Backlog', 'slug' => 'backlog', 'color' => '#64748b', 'position' => 0],
            ['name' => 'To Do', 'slug' => 'todo', 'color' => '#3b82f6', 'position' => 1],
            ['name' => 'In Progress', 'slug' => 'in-progress', 'color' => '#f59e0b', 'position' => 2],
            ['name' => 'Review', 'slug' => 'review', 'color' => '#8b5cf6', 'position' => 3],
            ['name' => 'Done', 'slug' => 'done', 'color' => '#10b981', 'position' => 4],
        ];

        $columnsByProject = [];
        foreach ([$coreProject, $mobileProject, $infraProject] as $project) {
            foreach ($defaultColumns as $col) {
                $columnsByProject[$project->key][$col['slug']] = BoardColumn::firstOrCreate(
                    ['project_id' => $project->id, 'slug' => $col['slug']],
                    [
                        'name' => $col['name'],
                        'color' => $col['color'],
                        'position' => $col['position'],
                    ]
                );
            }
        }

        $starterTickets = [
            [
                'project' => $coreProject,
                'column' => 'backlog',
                'key' => 'TRK-101',
                'title' => 'Design customizable workflow transition rules',
                'issue_type' => 'story',
                'priority' => 'medium',
                'assignee_id' => $alex->id,
                'metadata' => ['labels' => ['workflow', 'architecture'], 'story_points' => 5],
            ],
            [
                'project' => $coreProject,
                'column' => 'todo',
                'key' => 'TRK-102',
                'title' => 'Configure Sanctum SPA cookie authentication flow',
                'issue_type' => 'task',
                'priority' => 'high',
                'assignee_id' => $sam->id,
                'metadata' => ['labels' => ['security', 'api'], 'story_points' => 3],
            ],
            [
                'project' => $coreProject,
                'column' => 'in-progress',
                'key' => 'TRK-103',
                'title' => 'Build drag-and-drop Kanban board column persistence',
                'issue_type' => 'story',
                'priority' => 'urgent',
                'assignee_id' => $alex->id,
                'metadata' => ['labels' => ['frontend', 'kanban'], 'story_points' => 8],
            ],
            [
                'project' => $coreProject,
                'column' => 'review',
                'key' => 'TRK-104',
                'title' => 'Verify Apache mod_proxy_wstunnel WebSocket HMR headers',
                'issue_type' => 'bug',
                'priority' => 'high',
                'assignee_id' => $jordan->id,
                'metadata' => ['labels' => ['docker', 'apache'], 'story_points' => 2],
            ],
            [
                'project' => $coreProject,
                'column' => 'done',
                'key' => 'TRK-105',
                'title' => 'Initialize Trackket monorepo and Docker Compose stack',
                'issue_type' => 'task',
                'priority' => 'medium',
                'assignee_id' => $sam->id,
                'metadata' => ['labels' => ['devops'], 'story_points' => 3],
            ],
            [
                'project' => $infraProject,
                'column' => 'in-progress',
                'key' => 'INF-101',
                'title' => 'Configure Redis queue worker health monitoring',
                'issue_type' => 'task',
                'priority' => 'high',
                'assignee_id' => $jordan->id,
                'metadata' => ['labels' => ['redis', 'queues'], 'story_points' => 3],
            ],
        ];

        foreach ($starterTickets as $item) {
            $col = $columnsByProject[$item['project']->key][$item['column']];
            Ticket::firstOrCreate(
                ['key' => $item['key']],
                [
                    'project_id' => $item['project']->id,
                    'board_column_id' => $col->id,
                    'title' => $item['title'],
                    'issue_type' => $item['issue_type'],
                    'priority' => $item['priority'],
                    'position' => 0,
                    'assignee_id' => $item['assignee_id'],
                    'reporter_id' => $alex->id,
                    'metadata' => $item['metadata'],
                ]
            );
        }
    }
}
