<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReviewController;

Route::get('/', [HomeController::class, 'index'])->name('home');



// nyoba

// Route::get('/books/{book}/reviews/create',[ReviewController::class,'create'])->name('reviews.create');
// Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');


Route::get('/reviews/create', [ReviewController::class, 'create'])->name('reviews.create');

Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

// previwe + edit + delete
Route::get('/reviews/preview/{book}', [ReviewController::class, 'preview'])->name('reviews.preview');
Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
Route::delete('/reviews/{review}/delete', [ReviewController::class, 'destroy'])->name('reviews.delete');



// create n store
Route::get('/reviews/create', [ReviewController::class, 'create'])->name('reviews.create');
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');


// genre
// Route::get('/genre', [HomeController::class, 'index'])->name('genre');

// review saya
// Route::get('/reviews/myReview', [ReviewController::class, 'myReview'])->name('reviews.myReview');


// search
Route::get('/search',[ReviewController::class,'search'])->name('search');