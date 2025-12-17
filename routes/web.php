<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Laravel routes FIRST
|--------------------------------------------------------------------------
*/

// Jetstream dashboard (Blade)


// Optional Blade weather route (if still used)
Route::get('/weather', [WeatherController::class, 'getWeather']);

/*
|--------------------------------------------------------------------------
| React SPA Route (MUST BE LAST)
|--------------------------------------------------------------------------
| This serves React via Blade so CSRF works
|--------------------------------------------------------------------------
*/

Route::get('/{any}', function () {
    return view('app'); // resources/views/app.blade.php
})->where('any', '^(?!api|login|register|logout|dashboard).*$');
