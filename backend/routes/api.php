<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\QRCodeController;
use App\Http\Controllers\Api\MembershipController;
use App\Http\Controllers\Api\ShopController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\DashboardController;

/**
 * Routes d'authentification (publiques)
 */
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
});

/**
 * Routes protégées (authentification requise)
 */
Route::middleware('auth:sanctum')->group(function () {
    
    // Authentification
    Route::prefix('auth')->group(function () {
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::put('/profile', [AuthController::class, 'updateProfile']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/refresh-token', [AuthController::class, 'refreshToken']);
        Route::post('/change-password', [AuthController::class, 'changePassword']);
    });

    // QR Codes
    Route::prefix('qr-codes')->group(function () {
        Route::get('/my', [QRCodeController::class, 'myQRCode']);
        Route::post('/regenerate', [QRCodeController::class, 'regenerate']);
        Route::post('/verify', [QRCodeController::class, 'verify']);
        Route::get('/download', [QRCodeController::class, 'download']);
    });

    // Courses
    Route::prefix('courses')->group(function () {
        Route::get('/', [CourseController::class, 'index']);
        Route::get('/categories', [CourseController::class, 'categories']);
        Route::get('/{course}', [CourseController::class, 'show']);
        Route::get('/{course}/schedules', [CourseController::class, 'schedules']);
        Route::get('/{course}/capacity-status', [CourseController::class, 'capacityStatus']);
        
        // Admin/Manager seulement
        Route::middleware('role:admin|manager')->group(function () {
            Route::post('/', [CourseController::class, 'store']);
            Route::put('/{course}', [CourseController::class, 'update']);
            Route::delete('/{course}', [CourseController::class, 'destroy']);
            Route::post('/{course}/schedules', [CourseController::class, 'addSchedule']);
        });
    });

    // Reservations
    Route::prefix('reservations')->group(function () {
        Route::get('/my', [ReservationController::class, 'myReservations']);
        Route::post('/', [ReservationController::class, 'store']);
        Route::post('/{reservation}/cancel', [ReservationController::class, 'cancel']);
        Route::get('/{reservation}', [ReservationController::class, 'show']);
        Route::get('/available-slots', [ReservationController::class, 'availableSlots']);
    });

    // Memberships
    Route::prefix('memberships')->group(function () {
        Route::get('/my', [MembershipController::class, 'myMemberships']);
        Route::get('/active', [MembershipController::class, 'active']);
        Route::post('/', [MembershipController::class, 'store']);
        Route::post('/{membership}/renew', [MembershipController::class, 'renew']);
        Route::post('/{membership}/freeze', [MembershipController::class, 'freeze']);
        Route::post('/{membership}/cancel', [MembershipController::class, 'cancel']);
        Route::get('/payments/history', [MembershipController::class, 'paymentHistory']);
    });

    // Shop
    Route::prefix('shop')->group(function () {
        Route::get('/products', [ShopController::class, 'products']);
        Route::get('/products/{product}', [ShopController::class, 'product']);
        Route::get('/categories', [ShopController::class, 'categories']);
        Route::post('/orders', [ShopController::class, 'createOrder']);
        Route::get('/orders/my', [ShopController::class, 'myOrders']);
        Route::get('/orders/{order}', [ShopController::class, 'orderDetails']);
        Route::post('/orders/{order}/cancel', [ShopController::class, 'cancelOrder']);
        Route::get('/products/{product}/status', [ShopController::class, 'productStatus']);
    });

    // Notifications
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::post('/{notification}/read', [NotificationController::class, 'markAsRead']);
        Route::post('/read-all', [NotificationController::class, 'markAllAsRead']);
        Route::delete('/{notification}', [NotificationController::class, 'destroy']);
    });

    // Dashboards
    Route::prefix('dashboard')->group(function () {
        Route::get('/member', [DashboardController::class, 'memberDashboard']);
        Route::get('/coach', [DashboardController::class, 'coachDashboard']);
        Route::get('/admin', [DashboardController::class, 'adminDashboard'])->middleware('role:admin|manager');
    });
});

/**
 * Route de vérification de QR code (semi-publique pour les bornes de contrôle)
 */
Route::post('/qr/verify', [QRCodeController::class, 'verify'])->middleware('api-key');
