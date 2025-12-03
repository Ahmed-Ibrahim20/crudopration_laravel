<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\PostsController;

Route::get('/', function () {
     return view('welcome');
});

Route::get('/youtube', function () {
     return view('test');
});

Route::get('/welcome', function () {
     return "Welcome Ahmed";
});



//Route::get('/name', [UsersController::class, 'index'])->name('showdata');
 
Route::get('/show', [PostsController::class, 'index'])->name('showposts');
Route::get('/create', [PostsController::class, 'create'])->name('createposts');
Route::post('/store', [PostsController::class, 'store'])->name('storeposts');


//Route::resource('/posts', PostsController::class);


// Route::post();
// Route::put();
// Route::patch();
// Route::delete();