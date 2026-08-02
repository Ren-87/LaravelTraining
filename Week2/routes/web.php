<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaskController;
use App\Models\Category;

// Home Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// About Page
Route::get('/about', [HomeController::class, 'about'])->name('about');

// Tasks Routes
Route::resource('tasks', TaskController::class)
    ->middleware('request.logger');



Route::get('/n1', function () {

    $categories = Category::with('products')->get();

    foreach ($categories as $category) {
        foreach ($category->products as $product) {
            $product->name;
        }
    }

    return 'Done';
});