<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BlogController::class, 'index']);
Route::get('/memeable-thoughts', [BlogController::class, 'index']);

Route::group(['prefix' => 'memeable-thoughts'], function(){

    Route::get('/authors', [UserController::class, 'addUserView'])->name('blog.users');
    Route::post('/authors', [UserController::class, 'addUser'])->name('users.store');

    Route::group(['prefix' => '/thoughts'], function(){
        Route::get('/', [BlogController::class, 'blogsView'])->name('blog.list');
        Route::post('/', [BlogController::class, 'addBlog'])->name('blog.store');

        Route::get('/create', [BlogController::class, 'newBlogView'])->name('blog.create');
    });
});