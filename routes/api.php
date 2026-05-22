<?php

use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\SubscriptionController;
use Illuminate\Support\Facades\Route;

// ================= USER ENDPOINTS (Jika Ada) =================

// ================= SERVICE ENDPOINTS =================
Route::get('services/status/{status}', [ServiceController::class, 'getByStatus']); // 6. Get All by Status
Route::patch('services/{id}/activate', [ServiceController::class, 'activate']);    // 7. Change Status (Active)
Route::patch('services/{id}/deactivate', [ServiceController::class, 'deactivate']);// 7. Change Status (Inactive)
Route::apiResource('services', ServiceController::class); // 1, 2, 3, 4, 5
Route::get('/services/search/{name}', [ServiceController::class, 'search']);

// ================= CUSTOMER ENDPOINTS =================
Route::get('customers/status/{status}', [CustomerController::class, 'getByStatus']); // 6. Get All by Status
Route::patch('customers/{id}/activate', [CustomerController::class, 'activate']);    // 7. Change Status (Active)
Route::patch('customers/{id}/deactivate', [CustomerController::class, 'deactivate']);// 7. Change Status (Inactive)
Route::apiResource('customers', CustomerController::class); // 1, 2, 3, 4, 5

// ================= SUBSCRIPTION ENDPOINTS =================
Route::get('subscriptions/status/{status}', [SubscriptionController::class, 'getByStatus']); // 6. Get All by Status
Route::patch('subscriptions/{id}/activate', [SubscriptionController::class, 'activate']);    // 7. Change Status (Active)
Route::patch('subscriptions/{id}/deactivate', [SubscriptionController::class, 'deactivate']);// 7. Change Status (Inactive)
// Catatan: Hanya Create, Get All, Get by ID (Sesuai instruksi: Tanpa Update & Delete)
Route::resource('subscriptions', SubscriptionController::class)->only(['index', 'store', 'show']);