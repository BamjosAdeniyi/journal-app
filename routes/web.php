<?php

use App\Http\Controllers\JournalEntryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::resource('entries', JournalEntryController::class)
    ->middleware('auth');

// Alternative
// Route::middleware('auth')->group(function () {
//     Route::resource('entries', JournalEntryController::class);
// });

require __DIR__.'/auth.php';
