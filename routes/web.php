<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProjectorController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| LANDING
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT (AUTO ROLE)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('siswa.dashboard');

})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    Route::resource('projectors', ProjectorController::class);

    Route::resource('loans', LoanController::class);

    Route::post('loans/{loan}/return', [LoanController::class, 'return'])
        ->name('loans.return');

    Route::get('/riwayat', [LoanController::class, 'history'])
        ->name('loans.history');
});

/*
|--------------------------------------------------------------------------
| SISWA ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('siswa')->name('siswa.')->group(function () {

    Route::get('/dashboard', [SiswaController::class, 'index'])
        ->name('dashboard');

    Route::get('/loans', [SiswaController::class, 'loans'])
        ->name('loans.index');

    Route::get('/loans/create', [SiswaController::class, 'createLoan'])
        ->name('loans.create');

    Route::post('/loans', [SiswaController::class, 'storeLoan'])
        ->name('loans.store');

    Route::get('/loans/{loan}', [SiswaController::class, 'showLoan'])
        ->name('loans.show');

    Route::post('/loans/{loan}/return', [App\Http\Controllers\SiswaController::class, 'returnLoan'])->name('loans.return');

    Route::get('/history', [SiswaController::class, 'history'])
        ->name('history');
});

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';