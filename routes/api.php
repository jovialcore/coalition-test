<?php

use App\Http\Controllers\Api\ReorderTasksController;
use Illuminate\Support\Facades\Route;

Route::patch('tasks/reorder', ReorderTasksController::class)->name('api.tasks.reorder');
