<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Route artikel
Route::controller(\App\Http\Controllers\ArticleController::class)->group(function () {
    Route::get('/articles', 'list')->name('article.list'); // TUGAS 2 & 5
    Route::match(['get', 'post'], '/articles/create', 'create')->name('article.create');
    Route::get('/articles/{slug}', 'single')->name('article.single'); // TUGAS 3 & 4
    Route::match(['get', 'post'], '/articles/{id}/edit', 'edit')->name('article.edit');
    Route::post('/articles/{id}/delete', 'delete')->name('article.delete');
    Route::post('/articles/{id}/comment', 'comment')->name('article.comment');
});

// TUGAS 3: Route hapus komentar
Route::delete('/comments/{id}', [\App\Http\Controllers\ArticleCommentController::class, 'delete'])->name('article.comment.delete');

// TUGAS 4: Route ubah komentar
Route::post('/comments/{id}/edit', [\App\Http\Controllers\ArticleCommentController::class, 'edit'])->name('article.comment.edit');
