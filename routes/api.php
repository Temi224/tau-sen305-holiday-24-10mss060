<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CommentController;
use App\Http\Controllers\Api\V1\PostController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::prefix('auth')->name('auth.')->controller(AuthController::class)->group(function () {
        Route::post('/register', 'register')->name('register');
        Route::post('/login', 'login')->name('login');

        Route::middleware('auth:api')->group(function () {
            Route::get('/me', 'me')->name('me');
            Route::post('/refresh', 'refresh')->name('refresh');
            Route::post('/logout', 'logout')->name('logout');
        });
    });

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/{post}', [PostController::class, 'show'])->whereNumber('post')->name('posts.show');

    Route::middleware('auth:api')->group(function () {
        Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
        Route::match(['put', 'patch'], '/posts/{post}', [PostController::class, 'update'])
            ->whereNumber('post')
            ->name('posts.update');
        Route::delete('/posts/{post}', [PostController::class, 'destroy'])
            ->whereNumber('post')
            ->name('posts.destroy');
        Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
            ->whereNumber('post')
            ->name('posts.comments.store');
        Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
            ->whereNumber('comment')
            ->name('comments.destroy');
    });
});
