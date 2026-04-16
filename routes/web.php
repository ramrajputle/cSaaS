<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\CourseCategoryController;
use App\Http\Controllers\TaxSlabController;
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

// Master Data Routes
Route::middleware('auth')->prefix('masters')->name('masters.')->group(function () {
    // Academic Masters
    Route::resource('course-categories', CourseCategoryController::class);
    Route::resource('tax-slabs', TaxSlabController::class);
});

require __DIR__.'/auth.php';

Route::post('/language/user-locale', [LanguageController::class, 'updateLocale'])->name('language.update');
Route::post('/admin/language/upload', [LanguageController::class, 'uploadDictionary'])->name('language.upload')->middleware('auth'); // Require auth broadly for now
