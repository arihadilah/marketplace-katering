<?php

use Illuminate\Support\Facades\Route;

Route::get('/register', [AuthController::class, 'showRegistration']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('menus', MenuController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('invoices', InvoiceController::class);
});

Route::get('/', function () {
    return view('dashboard');
});

Route::middleware('auth')->get('/dashboard', function () {
    return view('dashboard');
});