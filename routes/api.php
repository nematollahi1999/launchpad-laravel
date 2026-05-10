<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// apiResource Creates Automatically
// GET /api/tasks (to list all tasks)
// POST /api/tasks (to create a task)
// GET /api/tasks/{id} (to see one task)
// PUT /api/tasks/{id} (to update a task)
// DELETE /api/tasks/{id} (to delete a task)

// Protected routes (Only accessible with a valid token)
Route::group(['middleware' => 'auth:sanctum'], function() {
    Route::apiResource('tasks', TaskController::class);
});