<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;

// Authenticated user info
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Logout route
Route::middleware('auth:sanctum')->post('/logout', function () {
    auth()->logout();
    return response()->json(['message' => 'Logged out']);
});

// Weather API
Route::get('/weather', [WeatherController::class, 'getWeather']);
