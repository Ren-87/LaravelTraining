<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaskController;

// Home Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// About Page
Route::get('/about', [HomeController::class, 'about'])->name('about');

// Tasks Routes
Route::resource('tasks', TaskController::class)
    ->middleware('request.logger');