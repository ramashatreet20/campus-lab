<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    // API 1: Get all tasks with main attributes
    public function index(): JsonResponse
    {
        $tasks = Task::select(
            'id',
            'title',
            'status',
            'priority',
            'due_date'
        )->get();

        return response()->json([
            'success' => true,
            'count' => $tasks->count(),
            'data' => $tasks
        ]);
    }

    // API 2: Get one task with all details
    public function show($id): JsonResponse
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json([
                'success' => false,
                'message' => 'Task not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $task
        ]);
    }
}
