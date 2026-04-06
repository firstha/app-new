<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\PaymentController;


    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    
    Route::middleware('jwt')->group(function () {
        Route::get('/user', function () {
            return auth()->user();
        });
    });

    Route::middleware(['jwt', 'role:admin'])->group(function () {
        Route::get('/admin', function () {
            return "Admin Only";
        });
    });

     // USER
    Route::middleware(['jwt', 'role:user'])->group(function () {
        Route::post('/loans', [LoanController::class, 'store']);
        Route::get('/my-loans', [LoanController::class, 'myLoans']);
        Route::post('/pay/{loanId}', [PaymentController::class, 'createTransaction']);
        Route::post('/midtrans/callback', [PaymentController::class, 'callback']);
    });

    // ADMIN
    Route::middleware(['jwt', 'role:admin'])->group(function () {
        Route::get('/loans', [LoanController::class, 'index']);
        Route::post('/loans/{id}/approve', [LoanController::class, 'approve']);
        Route::post('/loans/{id}/reject', [LoanController::class, 'reject']);
    });