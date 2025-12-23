<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExampleController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::resource('examples', ExampleController::class);
