<?php


use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CommentController;
use App\Http\Controllers\Api\V1\PostController;
use App\Http\Controllers\Api\V1\SearchController;
use App\Http\Controllers\Api\V1\TagController;
use App\Http\Controllers\CategoryController;
use App\Models\Post;

Route::controller(AuthController::class)->prefix('auth')->group(function () {
    Route::post('register', 'register')->name('user.register');
    Route::post('login', 'login')->name('user.login');
    Route::middleware(['auth:sanctum'])->post('logout', 'logout')->name('user.logout');
});

Route::controller(PostController::class)->prefix('posts')->group(function () {
    Route::get('', 'index')->name('posts.index');
    Route::get('{slug}', 'show')->name('posts.show');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('', 'store')->can('create', Post::class)
            ->name('posts.store');
        Route::post('{post}/like', 'like')->name('posts.like');
        Route::post('{post}/save', 'save')->name('posts.save');
        Route::patch('{post}', 'update')->can('update', Post::class)
            ->name('posts.update');
        Route::delete('{post}', 'destroy')->can('delete', Post::class)
            ->name('posts.destroy');
    });

    Route::prefix('{slug}/comments')->group(function () {
        Route::get('', [CommentController::class, 'index'])->name('comments.index');
        Route::post('', [CommentController::class, 'store'])
            ->middleware('auth:sanctum')
            ->name('comments.store');
    });
});

Route::controller(CommentController::class)->prefix('comments')->group(function () {
    Route::middleware('auth:sanctum')->group(function () {
        Route::patch('{comment}', 'update')
            ->name('comments.update');
        Route::delete('{comment}', 'destroy')
            ->name('comments.destroy');
    });
});

Route::controller(TagController::class)->prefix('tags')->group(function () {
    Route::get('', 'index')->name('tags.index');
    Route::get('{slug}', 'show')->name('tags.show');
});

Route::controller(CategoryController::class)->prefix('categories')->group(function () {
    Route::get('', 'index')->name('categories.index');
    Route::get('{slug}', 'show')->name('categories.show');
    Route::get('{slug}/posts', 'posts')->name('categories.posts');
});

Route::post('search', [SearchController::class, '__invoke'])->name('search');
