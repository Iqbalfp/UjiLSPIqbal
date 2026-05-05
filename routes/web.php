<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LoanController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('web.login');
Route::post('/login', [AuthController::class, 'login'])->name('web.login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])->name('web.register');
Route::post('/register', [AuthController::class, 'register'])->name('web.register.submit');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('web.dashboard');

    Route::post('/pinjam/{id}', [LoanController::class, 'pinjam'])->name('web.pinjam');
    Route::put('/loans/{loan}', [LoanController::class, 'update'])->name('web.loans.update');

    Route::get('/items/create', [ItemController::class, 'create'])->name('web.items.create');
    Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('web.items.edit');
    Route::post('/items', [ItemController::class, 'store'])->name('web.items.store');
    Route::put('/items/{item}', [ItemController::class, 'update'])->name('web.items.update');
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('web.items.destroy');

    Route::get('/admin/activity-logs', [AdminController::class, 'activityLogs'])->name('web.admin.activity-logs');
    Route::get('/admin/report', [AdminController::class, 'generateReport'])->name('web.admin.report');

    Route::get('/logout', [AuthController::class, 'logout'])->name('web.logout');
});
