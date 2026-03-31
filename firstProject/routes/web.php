<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RequirementController;

// Register
Route::get('/', [CustomerController::class, 'getRegistration'])->name('register');
Route::post('/register', [CustomerController::class, 'store'])->name('register.store');

// Login
Route::get('/login', [CustomerController::class, 'showLogin'])->name('login');
Route::post('/login', [CustomerController::class, 'login'])->name('login.post');

// Logout
Route::get('/logout', [CustomerController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['check.login'])->group(function () {

    Route::get('/customers', [CustomerController::class, 'customers'])->name('customers');

    Route::get('/requirements', [RequirementController::class, 'index'])->name('requirements');

    Route::get('/requirements/create', [RequirementController::class, 'create'])->name('requirements.create');

    Route::post('/requirements/store', [RequirementController::class, 'store'])->name('requirements.store');
});