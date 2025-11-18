<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TaskController::class, 'index'])->name('tasks.index');

Route::resource('tasks', TaskController::class)->except(['index', 'show']);

Route::post('tasks/reorder', [TaskController::class, 'reorder'])->name('tasks.reorder');

Route::post('projects', [ProjectController::class, 'store'])->name('projects.store');

Route::get('/dashboard', function () {
    return redirect()->route('tasks.index');
})->name('dashboard');
