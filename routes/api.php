<?php 

use App\Http\Controllers\Api\ServiceController;
use Illuminate\Support\Facades\Route;

// Menyediakan endpoint otomatis: GET, POST, PUT, DELETE untuk services
Route::apiResource('services', ServiceController::class);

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