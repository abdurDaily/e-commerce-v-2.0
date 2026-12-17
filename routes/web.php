<?php

use App\Http\Controllers\Backend\Category\CategoryController;
use App\Http\Controllers\Backend\ProfileController as BackendProfileController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




/**
 * BACKEND ROUTES
 */
Route::prefix('/admin/')->group(function () {

    //**PROFILE UPDATE */
    Route::get('/profile', [BackendProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [BackendProfileController::class, 'update'])->name('profile.update.own');
    Route::post('/profile-image', [BackendProfileController::class, 'updateProfileImage'])->name('profile.update.image');
    
    //**CATEGORY UPDATE */
    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    Route::post('/category', [CategoryController::class, 'store'])->name('category.store');    Route::delete('/category/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');
});




require __DIR__.'/auth.php';
