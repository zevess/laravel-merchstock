<?php

use App\Http\Controllers\ArtistController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;


Route::get("/", [ProductController::class, "index"])->name('index');

Route::as("products.")->group(function () {
    Route::get("/products", [ProductController::class, "index"])->name('index');
    Route::post("/products", [ProductController::class, "store"])->name('store')->middleware('auth');
    Route::get("/products/create", [ProductController::class, "create"])->name('create')->middleware('auth');
    Route::get("/product/{slug}-{id}", [ProductController::class, "show"])->where([
        'slug' => '[a-z0-9-]+',
        'id'   => '[0-9]+',
    ])
        ->name('show');
});

Route::as("artists.")->group(function () {
    Route::get("/artists", [ArtistController::class, "index"])->name('index');
    Route::post("/artists", [ArtistController::class, "store"])->name('store')->middleware('auth');
    Route::get("/artists/create", [ArtistController::class, "create"])->name('create')->middleware('auth');
    Route::get("/artist/{slug}-{id}", [ArtistController::class, "show"])->where([
        'slug' => '[a-z0-9-]+',
        'id'   => '[0-9]+',
    ])
        ->name('show');
});

Route::as("categories.")->group(function () {
    Route::get("/categories", [CategoryController::class, "index"])->name('index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('store')->middleware('auth');
    Route::get("/categories/create", [CategoryController::class, "create"])->name('create')->middleware('auth');
    
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
