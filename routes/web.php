<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\ProfileController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

//CRUD
Route::get('/posts', [PostController::class,'index'])->name('posts.index');
Route::get('/posts/create',[PostController::class,'create'])->name('posts.create');
Route::get('/posts/{post}',[PostController::class,'show'])->name('posts.show');
Route::post('/posts',[PostController::class,'store'])->name('posts.store');
Route::get('/posts/{post}/edit',[PostController::class,'edit'])->name('posts.edit');
Route::put('/posts/{post}',[PostController::class, 'update'])->name('posts.update');
Route::delete('posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');


//admin login
Route::get('admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::get('login', fn() => redirect()->route('admin.login'))->name('login');

Route::post('admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');

//AdminMiddleware Pages
Route::middleware(['auth',AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/posts', [AdminController::class, 'posts'])->name('posts');
        Route::post('/posts/{id}/approve', [AdminController::class, 'approvePost'])->name('posts.approve');
        Route::get('posts/pending', [AdminController::class, 'pendingPosts'])->name('posts.pending');
        Route::post('/posts/{id}/reject', [AdminController::class, 'rejectPost'])->name('posts.reject');
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::post('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');

        // logout
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });

    Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


    require __DIR__.'/auth.php';
