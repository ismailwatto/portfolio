<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [HomeController::class, 'index']);
Route::match(['get','post'], '/contact-submit', [HomeController::class, 'contact'])->name('contact.submit');

