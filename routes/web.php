<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JournalController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {

    $journals = Auth::user()
        ->journals()
        ->latest()
        ->get();

    $totalJournals = $journals->count();


    $todayMood = Auth::user()
        ->journals()
        ->whereDate('created_at', today())
        ->latest()
        ->first();


    return view('dashboard', compact(
        'journals',
        'totalJournals',
        'todayMood'
    ));

})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::resource('journals', JournalController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';