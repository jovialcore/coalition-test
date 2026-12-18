<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/tasks');

Route::post('projects', [ProjectController::class, 'store'])->name('projects.store');

Route::resource('tasks', TaskController::class)->except(['create', 'show']);
