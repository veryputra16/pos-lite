<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    if (!auth()->check()) {
        return redirect('/admin/login');
    }

    return auth()->user()->role === 'cashier'
        ? redirect('/cashier')
        : redirect('/admin');
});
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\AuthController;

// Route::get('/', [AuthController::class, 'login'])->name('login');

// Route::post('/login', [AuthController::class, 'authenticate']);

// Route::post('/logout', [AuthController::class, 'logout']);

// Route::middleware('auth')->group(function () {

//     Route::get('/dashboard', function () {
//         return view('dashboard');
//     });
// });