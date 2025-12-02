<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\VendorSupportController;
//use App\Http\Controllers\ClientSupportController;
//use App\Http\Controllers\ClientOrderController;
//use App\Http\Controllers\ClientDashboardController;
use App\Models\WasteListing;

//
// AUTH
//
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

//
// USER
//
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->post('/update-profile', [AuthController::class, 'updateProfile']);
Route::middleware('auth:sanctum')->post('/upload-photo', [AuthController::class, 'uploadPhoto']);

//
// CLIENT ROUTES
//
//Route::middleware('auth:sanctum')->post('/client/order/create', [ClientOrderController::class, 'createOrder']);
//Route::middleware('auth:sanctum')->get('/client/dashboard', [ClientDashboardController::class, 'dashboard']);
Route::middleware('auth:sanctum')->get('/orders/client', [OrderController::class, 'clientOrders']);

//Route::middleware('auth:sanctum')->get('/client/tickets', [ClientSupportController::class, 'getTickets']);
//Route::middleware('auth:sanctum')->post('/client/ticket/create', [ClientSupportController::class, 'createTicket']);

//
// VENDOR ROUTES
//
Route::middleware('auth:sanctum')->get('/orders/vendor', [OrderController::class, 'vendorOrders']);
Route::middleware('auth:sanctum')->get('/vendor/tickets', [VendorSupportController::class, 'getTickets']);
Route::middleware('auth:sanctum')->post('/vendor/ticket/create', [VendorSupportController::class, 'createTicket']);
Route::middleware('auth:sanctum')->get('/vendor/listings', function () {
    return WasteListing::all();
});

//
// PUBLIC LISTINGS
//
Route::get('/listings', function () {
    return WasteListing::all();
});
