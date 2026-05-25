<?php

use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\SubscriptionController;
use Illuminate\Support\Facades\Route;

// SERVICE 
Route::get('services/status/{status}', [ServiceController::class, 'getByStatus']); 
Route::put('services/{id}/activate', [ServiceController::class, 'activate']);     
Route::put('services/{id}/deactivate', [ServiceController::class, 'deactivate']); 
Route::put('services/{id}', [ServiceController::class, 'update']); 
Route::apiResource('services', ServiceController::class); 
Route::get('/services/search/{name}', [ServiceController::class, 'search']);

// CUSTOMER ENDPOINTS 
Route::get('customers/status/{status}', [CustomerController::class, 'getByStatus']); 
Route::put('customers/{id}/activate', [CustomerController::class, 'activate']);     
Route::put('customers/{id}/deactivate', [CustomerController::class, 'deactivate']); 
Route::put('customers/{id}', [CustomerController::class, 'update']); 
Route::apiResource('customers', CustomerController::class);

// SUBSCRIPTION 
Route::get('subscriptions/status/{status}', [SubscriptionController::class, 'getByStatus']); 

Route::put('subscriptions/{id}/status', [SubscriptionController::class, 'updateStatus']); 
Route::put('subscriptions/{id}', [SubscriptionController::class, 'update']); 

Route::apiResource('subscriptions', SubscriptionController::class);