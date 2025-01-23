<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'homepage'])->name('home');
Route::get('/about-us', [PublicController::class, 'aboutUs'])->name('aboutUs');
Route::get('/services', [PublicController::class, 'services'])->name('services');
Route::get('/services/detail/{name}', [PublicController::class, 'detail'])->name('servicesDetail');


