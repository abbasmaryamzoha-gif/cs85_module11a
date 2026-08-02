<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\WeatherController;

Route::redirect('/', '/weather');
Route::get('/weather', [WeatherController::class, 'index']);

