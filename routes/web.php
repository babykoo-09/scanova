<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\AIController;

/*
|--------------------------------------------------------------------------
| Halaman Awal
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    if (auth()->check()) {
        return redirect('/dashboard');
    }

    return redirect('/login');

});

/*
|--------------------------------------------------------------------------
| Route Setelah Login
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard',
        [ExpenseController::class, 'index'])
        ->name('dashboard');

    Route::post('/upload',
        [ExpenseController::class, 'store'])
        ->name('upload');

    Route::get('/history',
        [ExpenseController::class, 'history'])
        ->name('history');

    Route::get('/statistics',
        [ExpenseController::class, 'statistics'])
        ->name('statistics');

        Route::get(
    '/tips',
    [AIController::class,'tips']
);

    Route::delete('/delete/{id}',
        [ExpenseController::class, 'destroy'])
        ->name('delete');

});

/*
|--------------------------------------------------------------------------
| Auth Breeze
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
