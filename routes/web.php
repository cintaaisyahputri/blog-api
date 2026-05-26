<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('blogs.index'));


Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::get('blogs/trash', [BlogController::class, 'trash'])->name('blogs.trash');
Route::patch('blogs/{id}/restore', [BlogController::class, 'restore'])->name('blogs.restore');
Route::delete('blogs/{id}/force-delete', [BlogController::class, 'forceDelete'])->name('blogs.forceDelete');
Route::get('blogs/{blog}/pdf', [BlogController::class, 'pdf'])->name('blogs.pdf');

Route::middleware('auth')->group(function () {
    Route::resource('blogs', BlogController::class);
});