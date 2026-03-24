<?php

use App\TaskNotifier\UI\Controllers\CreateTaskController;
use App\TaskNotifier\UI\Controllers\DeleteTaskController;
use App\TaskNotifier\UI\Controllers\GetAllTasksController;
use App\TaskNotifier\UI\Controllers\MarkTaskAsDoneController;
use Illuminate\Support\Facades\Route;


Route::post('/tasks', CreateTaskController::class);
Route::get('/tasks', GetAllTasksController::class);
Route::patch('/tasks/{id}/done', MarkTaskAsDoneController::class);
Route::delete('/tasks/{id}', DeleteTaskController::class);
