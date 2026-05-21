<?php

use App\Http\Controllers\GpsTrackerController;
use Illuminate\Support\Facades\Route;

Route::prefix('gps-tracker')->group(function (): void {
    Route::get('/locations/latest', [GpsTrackerController::class, 'latest'])->name('api.gps-tracker.locations.latest');
    Route::post('/locations', [GpsTrackerController::class, 'storeFromApi'])->name('api.gps-tracker.locations.store');
});
