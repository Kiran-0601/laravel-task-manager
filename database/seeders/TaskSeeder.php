<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\Status;
use App\Models\Priority;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get status and priority IDs
        $todoStatus = Status::where('name', 'todo')->first()->id;
        $inProgressStatus = Status::where('name', 'in_progress')->first()->id;
        $doneStatus = Status::where('name', 'done')->first()->id;
        
        $lowPriority = Priority::where('name', 'low')->first()->id;
        $mediumPriority = Priority::where('name', 'medium')->first()->id;
        $highPriority = Priority::where('name', 'high')->first()->id;
                
        // High priority tasks
        Task::create([
            'title' => 'Fix critical production bug',
            'description' => 'Users are unable to login. This needs immediate attention.',
            'status_id' => $inProgressStatus,
            'priority_id' => $highPriority,
            'due_date' => now()->addDays(1)->format('Y-m-d'),
        ]);

        Task::create([
            'title' => 'Complete security audit',
            'description' => 'Review and update all security measures before the deadline.',
            'status_id' => $todoStatus,
            'priority_id' => $highPriority,
            'due_date' => now()->addDays(3)->format('Y-m-d'),
        ]);

        // Medium priority tasks
        Task::create([
            'title' => 'Implement new feature: User notifications',
            'description' => 'Add email and in-app notification system for users.',
            'status_id' => $inProgressStatus,
            'priority_id' => $mediumPriority,
            'due_date' => now()->addDays(10)->format('Y-m-d'),
        ]);

        Task::create([
            'title' => 'Update documentation',
            'description' => 'Update API documentation with new endpoints and examples.',
            'status_id' => $todoStatus,
            'priority_id' => $mediumPriority,
            'due_date' => now()->addDays(14)->format('Y-m-d'),
        ]);

        Task::create([
            'title' => 'Code review for PR #123',
            'description' => 'Review the new authentication module pull request.',
            'status_id' => $doneStatus,
            'priority_id' => $mediumPriority,
            'due_date' => now()->subDays(2)->format('Y-m-d'),
        ]);

        // Low priority tasks
        Task::create([
            'title' => 'Refactor legacy code in Utils module',
            'description' => 'Clean up and modernize the old utility functions.',
            'status_id' => $todoStatus,
            'priority_id' => $lowPriority,
            'due_date' => now()->addDays(30)->format('Y-m-d'),
        ]);

        Task::create([
            'title' => 'Research new frontend framework',
            'description' => 'Investigate Vue 3 vs React for the upcoming redesign.',
            'status_id' => $todoStatus,
            'priority_id' => $lowPriority,
            'due_date' => now()->addDays(21)->format('Y-m-d'),
        ]);

        Task::create([
            'title' => 'Organize team building event',
            'description' => 'Plan and schedule the quarterly team building activity.',
            'status_id' => $inProgressStatus,
            'priority_id' => $lowPriority,
            'due_date' => now()->addDays(45)->format('Y-m-d'),
        ]);
    }
}

