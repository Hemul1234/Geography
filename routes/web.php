<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CountriesController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CountryController;

Route::get('/', [CountriesController::class, 'show']);
Route::match(['get', 'post'], '/admin', [AdminController::class, 'form']);
Route::get('/{country}', [CountryController::class, 'show']);