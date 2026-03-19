<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::prefix('posts')->group(function () {
    Route::get('/', [App\Http\Controllers\PostController::class, 'index'])->name('posts.list');
    Route::get('/create', [App\Http\Controllers\PostController::class, 'create'])->name('posts.create');
    Route::post('/', [App\Http\Controllers\PostController::class, 'store'])->name('posts.store');
    Route::get('/{id}', [App\Http\Controllers\PostController::class, 'show'])->name('posts.show');
    Route::get('/{id}/edit', [App\Http\Controllers\PostController::class, 'edit'])->name('posts.edit');
    Route::put('/{id}', [App\Http\Controllers\PostController::class, 'update'])->name('posts.update');
    Route::delete('/{id}', [App\Http\Controllers\PostController::class, 'destroy'])->name('posts.destroy');
});