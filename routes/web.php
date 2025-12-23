<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExampleController;

Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

Route::resource('examples', ExampleController::class);
