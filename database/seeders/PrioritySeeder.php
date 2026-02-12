<?php

namespace Database\Seeders;

use App\Models\Priority;
use Illuminate\Database\Seeder;

class PrioritySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $priorities = [
            ['name' => 'low', 'label' => 'Low'],
            ['name' => 'medium', 'label' => 'Medium'],
            ['name' => 'high', 'label' => 'High'],
        ];

        foreach ($priorities as $priority) {
            Priority::create($priority);
        }
    }
}

