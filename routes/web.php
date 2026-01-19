<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

Route::get('/', function () {
    return view('index');
});

Route::get('/project', [ProjectController::class, 'index']);

Route::get('/login', function () {
    return view('auth.login');
});


Route::get('/test-image', function () {
    return view('test-image');
});
