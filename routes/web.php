<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeaveController;
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);

});


Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/leave/apply', [LeaveController::class, 'applyLeave']);

    Route::middleware(['auth', 'role:employee'])->group(function () {
    Route::get('/leave/my', [LeaveController::class, 'myLeaves']);
    Route::post('/leave/apply', [LeaveController::class, 'applyLeave']);
});


Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');


    Route::get('/leave/all', [LeaveController::class, 'allLeaves']);
    Route::post('/leave/update/{id}', [LeaveController::class, 'updateStatus']);
});

});
