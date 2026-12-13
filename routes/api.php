<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskController;

// API 1: Get all tasks
Route::get('/tasks', [TaskController::class, 'index']);

// API 2: Get one task by ID
Route::get('/tasks/{id}', [TaskController::class, 'show']);
