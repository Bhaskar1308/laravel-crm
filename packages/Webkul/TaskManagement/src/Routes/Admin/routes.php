<?php

use Illuminate\Support\Facades\Route;

Route::get('task-management', function () {
    return response('<h1>Task Management</h1><p>Admin task management page.</p>', 200);
})->name('admin.task_management.index');
