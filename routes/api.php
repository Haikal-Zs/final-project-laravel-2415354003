<?php 

use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\SubscriptionController;
use Illuminate\Support\Facades\Route;

// Menyediakan endpoint otomatis: GET, POST, PUT, DELETE untuk services
Route::apiResource('services', ServiceController::class);
Route::apiResource('customers', CustomerController::class);
Route::apiResource('subscriptions', SubscriptionController::class);

// Endpoint tambahan untuk aktivasi
Route::patch('services/{service}/activate', [ServiceController::class, 'activate']);
Route::patch('services/{service}/deactivate', [ServiceController::class, 'deactivate']);

Route::patch("services/{service}/activate", [
    ServiceController::class,
    "activate",
]);

Route::patch("services/{service}/deactivate", [
    ServiceController::class,
    "deactivate",
]);