<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\DashboardController;
use App\Http\Controllers\Api\Auth\RepairController;
use App\Http\Controllers\Api\Auth\CustomerController;
use App\Http\Controllers\Api\Auth\PhoneModelController;
use App\Http\Controllers\Api\Auth\PhoneController;
use App\Http\Controllers\Api\Auth\PriorityController;
use App\Http\Controllers\Api\Auth\StatusController;
use App\Http\Controllers\Api\Auth\InventryController;
use App\Http\Controllers\Api\Auth\ProductController;




Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/register', [RegisterController::class, 'register'])->name('register');
Route::middleware('auth:api')->post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// dashboard route
Route::middleware('auth:api')->get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// repair routes
Route::middleware('auth:api')->apiResource('/repairs', RepairController::class);
Route::middleware('auth:api')->get('/repairs/search/{ticket}', [RepairController::class, 'searchByTicket'])
    ->name('repairs.searchByTicket');
Route::middleware('auth:api')->get('/repairs/date/{date}', [RepairController::class, 'searchByDate'])
    ->name('repairs.searchByDate');
Route::middleware('auth:api')->post('/repairs/restore/{id}', [RepairController::class, 'restore'])
    ->name('repairs.restore');
// customer routes
Route::middleware('auth:api')->apiResource('/customers', CustomerController::class);

// phone routes
Route::middleware('auth:api')->apiResource('/phones', PhoneController::class);
// phone model routes
Route::middleware('auth:api')->apiResource('/phone-models', PhoneModelController::class);
// priority routes
Route::middleware('auth:api')->apiResource('/priorities', PriorityController::class);
// status routes
Route::middleware('auth:api')->apiResource('/statuses', StatusController::class);
// inventory routes
Route::middleware('auth:api')->apiResource('/inventories', InventryController::class);
//product routes
Route::middleware('auth:api')->apiResource('/products', ProductController::class);
