<?php

use App\Http\Controllers\Api\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// It Creates Automatically
// GET /api/tasks (to list all tasks)
// POST /api/tasks (to create a task)
// GET /api/tasks/{id} (to see one task)
// PUT /api/tasks/{id} (to update a task)
// DELETE /api/tasks/{id} (to delete a task)
Route::apiResource('tasks', TaskController::class);
