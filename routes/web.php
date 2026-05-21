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

Route::get('/my-work/{slug}', function (string $slug) {
    $works = [
        'training-uuk-posyandu-kia' => [
            'title' => 'Training UUK Posyandu KIA',
            'subtitle' => 'Latihan project web untuk kebutuhan UUK dan tema posyandu.',
            'image' => 'img/project-1.jpg',
            'stack' => ['Laravel', 'Blade', 'CSS'],
            'folder' => '/Users/zaskiarahmaadiya/Project/training-uuk-posyandu-kia',
            'description' => 'Project ini saya gunakan sebagai latihan pembuatan web dengan tema posyandu dan kebutuhan latihan UUK. Fokusnya ada pada tampilan halaman, alur sederhana, dan pembiasaan mengerjakan project berbasis web.',
        ],
        'absensi-siswa' => [
            'title' => 'Absensi Siswa',
            'subtitle' => 'Project berbasis Laravel untuk belajar membuat sistem absensi siswa.',
            'image' => 'img/project-2.jpg',
            'stack' => ['Laravel', 'PHP', 'MySQL'],
            'folder' => '/Users/zaskiarahmaadiya/Project/absensi_siswa',
            'description' => 'Project ini saya kerjakan untuk belajar membuat sistem absensi siswa. Dari project ini saya latihan memahami struktur Laravel, form input, dan pengelolaan data yang berhubungan dengan kebutuhan sekolah.',
        ],
        'kia-eskul' => [
            'title' => 'KIA Eskul',
            'subtitle' => 'Project web untuk pengelolaan kegiatan ekstrakurikuler dan latihan dashboard.',
            'image' => 'img/dashboard-preview.jpg',
            'stack' => ['Laravel', 'Dashboard UI', 'CRUD'],
            'folder' => '/Users/zaskiarahmaadiya/Project/kia-eskul',
            'description' => 'Project ini saya gunakan untuk latihan membuat website yang berhubungan dengan kegiatan ekstrakurikuler. Fokus utamanya adalah tampilan dashboard, pengelolaan data, dan pengalaman membuat project yang lebih rapi.',
        ],
    ];

    abort_unless(isset($works[$slug]), 404);

    return view('my-work.show', [
        'work' => $works[$slug],
    ]);
})->name('my-work.show');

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
