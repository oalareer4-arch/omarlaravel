<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('tasks', TaskController::class);

Route::get('tasks-archive', [TaskController::class, 'trashed'])->name('tasks.trashed');

Route::put('tasks/{id}/restore', [TaskController::class, 'restore'])->name('tasks.restore');

Route::delete('tasks/{id}/force-delete', [TaskController::class, 'forceDelete'])->name('tasks.forceDelete');

Route::get('switch-user/{id}', [TaskController::class, 'switchUser'])->name('user.switch');