<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            ['name' => 'todo', 'label' => 'To Do'],
            ['name' => 'in_progress', 'label' => 'In Progress'],
            ['name' => 'done', 'label' => 'Done'],
        ];

        foreach ($statuses as $status) {
            Status::create($status);
        }
    }
}

