<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// V3.0.0 M0.5 — root = landing SkillPath (bukan welcome Laravel)
Route::get('/', function () {
    return view('landing');
});

// V3.0.0 M0 — dashboard kosong sebagai titik start setelah login
Route::get('/dashboard', function () {
    return view('dashboard')
        ->with('user', auth()->user());
})->middleware(['auth'])->name('dashboard');

// V3.0.0 M0 — panel admin dilindungi is_admin (pengganti require_admin V2.6.6)
Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
