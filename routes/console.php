<?php

use Illuminate\Support\Facades\Artisan;
use App\Models\Task;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('tasks:seed-demo', function () {

    Task::insert([
        [
            'title' => 'Study Laravel',
            'description' => 'Learn Laravel basics and MVC architecture',
            'status' => 'pending',
            'priority' => 'high',
            'due_date' => '2026-12-20',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'title' => 'Complete Web Project',
            'description' => 'Build a Task Manager web application',
            'status' => 'in_progress',
            'priority' => 'high',
            'due_date' => '2026-12-25',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'title' => 'Read Database Chapter',
            'description' => 'Study SQL and database concepts',
            'status' => 'done',
            'priority' => 'medium',
            'due_date' => '2026-12-15',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'title' => 'Prepare Presentation',
            'description' => 'Prepare slides for university presentation',
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => '2026-12-28',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'title' => 'Practice Python',
            'description' => 'Practice Python programming exercises',
            'status' => 'in_progress',
            'priority' => 'low',
            'due_date' => '2026-12-30',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);

    $this->info('5 demo tasks added successfully!');

})->purpose('Add five demo tasks to the database');
