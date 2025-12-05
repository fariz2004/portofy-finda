<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontController;

Route::get('/', [frontController::class, 'home'])->name('home');
Route::get('/blog', [frontController::class, 'blogIndex'])->name('blog.index');
Route::get('/blog/{slug}', [frontController::class, 'showBlog'])->name('blog.show');
Route::post('/blog/{slug}/comment', [frontController::class, 'storeBlogComment'])->name('blog.comment.store');

Route::post('/contact', [frontController::class, 'contactStore'])->name('contact.store');

