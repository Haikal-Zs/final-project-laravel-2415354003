<?php

use Illuminate\Support\Facades\Route;

// Mengarahkan alamat utama dashboard ke halaman default (misalnya users)
Route::redirect('/dashboard', '/dashboard/users');

Route::prefix('dashboard')->group(function () {
    
    // 1. Rute Halaman Users
    Route::get('/users', function () {
        return view('dashboard.users');
    });

    // 2. Rute Halaman Customers
    Route::get('/customers', function () {
        return view('dashboard.customers');
    });

    // 3. Rute Halaman Services
    Route::get('/services', function () {
        return view('dashboard.services');
    });

    // 4. Rute Halaman Subscriptions
    Route::get('/subscriptions', function () {
        return view('dashboard.subscriptions');
    });
});