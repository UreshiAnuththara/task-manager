<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Redirect home to projects list
Route::get('/', function () {
    return redirect()->route('projects.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('projects.index');
})->name('dashboard');

// Project CRUD routes
Route::resource('projects', ProjectController::class);
