<?php

use App\Http\Controllers\MuralInspectionController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', AdminMiddleware::class])->group(function () {

    Route::get('/dashboard', function () {
        return redirect()->route('inspections.index');
    })->name('dashboard');

    Route::resource('inspections', MuralInspectionController::class);
});

require __DIR__.'/auth.php';