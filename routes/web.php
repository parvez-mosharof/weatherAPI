<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;

/*
|--------------------------------------------------------------------------
| Public Home (React)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('app'); // React home page
});

/*
|--------------------------------------------------------------------------
| Optional Blade / Controller routes
|--------------------------------------------------------------------------
*/
Route::get('/weather', [WeatherController::class, 'getWeather']);

/*
|--------------------------------------------------------------------------
| Protected React SPA routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->get('/{any}', function () {
    return view('app');
})->where('any', '^(dashboard|profile).*$');
