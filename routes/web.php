<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CommentController;
use App\Http\Controllers\Web\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('posts.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/my/posts', [PostController::class, 'mine'])->name('posts.mine');
    Route::get('/my/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/my/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/my/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::patch('/my/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/my/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/posts/{post}/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');
});
