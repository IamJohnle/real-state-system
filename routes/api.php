<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\AdminController;

// Auth Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public Properties Routes
Route::get('/properties', [PropertyController::class, 'index']);
Route::get('/properties/{id}', [PropertyController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);

    // SELLER ROUTES
    Route::middleware('role:seller')->group(function () {
        Route::post('/seller/properties', [PropertyController::class, 'store']);
        Route::put('/seller/properties/{id}', [PropertyController::class, 'update']);
        Route::delete('/seller/properties/{id}', [PropertyController::class, 'destroy']);
        Route::patch('/seller/properties/{id}/mark-sold', [PropertyController::class, 'markSold']);

        Route::get('/seller/reservations', [SellerController::class, 'reservations']);
        Route::patch('/seller/reservations/{id}/approve', [SellerController::class, 'approveReservation']);
        Route::patch('/seller/reservations/{id}/reject', [SellerController::class, 'rejectReservation']);

        Route::get('/seller/inquiries', [SellerController::class, 'inquiries']);
    });

    // BUYER ROUTES
    Route::middleware('role:buyer')->group(function () {
        Route::post('/properties/{id}/reserve', [BuyerController::class, 'reserve']);
        Route::get('/my-reservations', [BuyerController::class, 'myReservations']);

        Route::post('/properties/{id}/inquiry', [BuyerController::class, 'inquire']);
        Route::get('/my-inquiries', [BuyerController::class, 'myInquiries']);
    });

    // ADMIN ROUTES
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/users', [AdminController::class, 'users']);
        Route::patch('/admin/users/{id}/role', [AdminController::class, 'updateRole']);

        Route::get('/admin/properties', [AdminController::class, 'properties']);
        Route::delete('/admin/properties/{id}', [AdminController::class, 'deleteProperty']);

        Route::get('/admin/reservations', [AdminController::class, 'reservations']);
        Route::get('/admin/inquiries', [AdminController::class, 'inquiries']);
    });
});
