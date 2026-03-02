<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = ['new', 'in_progress', 'finished'];

        for ($i = 1; $i <= 10; $i++) {
            Task::create([
                'title' => "Task $i",
                'description' => "Description for task $i",
                'status' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}
