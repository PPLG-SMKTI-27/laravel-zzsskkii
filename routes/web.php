<?php

use App\Http\Controllers\GpsTrackerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('index');
});

Route::get('/project', [ProjectController::class, 'index']);

Route::get('/test-image', function () {
    return view('test-image');
});

Route::get('/gps-tracker', [GpsTrackerController::class, 'index'])->name('gps-tracker.index');
Route::post('/gps-tracker/locations', [GpsTrackerController::class, 'store'])->name('gps-tracker.locations.store');

Route::get('/teacher', [TeacherController::class, 'index'])
    ->name('teacher.index')
    ->middleware(['auth', 'is.teacher', 'check.age:18', 'log.activity']);

// Dashboard Route (Protected)
Route::get('/dashboard', function () {
    $projects = \App\Models\Project::where('user_id', auth()->id())->get();
    return view('dashboard', compact('projects'));
})->name('dashboard')->middleware('auth');

// Profile Routes (Protected)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Projects Routes (Protected)
Route::middleware('auth')->group(function () {
    Route::get('/admin/projects', [ProjectController::class, 'adminIndex'])->name('admin.projects.index');
    Route::get('/admin/projects/create', [ProjectController::class, 'create'])->name('admin.projects.create');
    Route::post('/admin/projects', [ProjectController::class, 'store'])->name('admin.projects.store');
    Route::get('/admin/projects/{project}/edit', [ProjectController::class, 'edit'])->name('admin.projects.edit');
    Route::put('/admin/projects/{project}', [ProjectController::class, 'update'])->name('admin.projects.update');
    Route::delete('/admin/projects/{project}', [ProjectController::class, 'destroy'])->name('admin.projects.destroy');
});

require __DIR__.'/auth.php';
