<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\BreedController;
use App\Http\Controllers\AdopterController;

Route::get('/', [PageController::class,'landing'])->name('landing');
Route::get('/about', [PageController::class,'about'])->name('about');

Route::resource('pets', PetController::class);
Route::get('breeds', [BreedController::class,'index'])->name('breeds.index');
Route::get('adopters', [AdopterController::class,'index'])->name('adopters.index');
