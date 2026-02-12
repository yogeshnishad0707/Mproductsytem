<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\BuyerAddressController;
use App\Http\Controllers\VendorAddressController;
use App\Http\Controllers\VendorBankDetailController;
use App\Http\Controllers\VendorIntegrationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\DatalistController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\VendorProductController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

// Public routes
Route::post('/register', [LoginController::class, 'register']);
Route::post('/login', [LoginController::class, 'loginapi']);




    Route::post('/buyer/profile', [ProfileController::class, 'updateBuyer']);
    Route::post('/vendor/profile', [ProfileController::class, 'updateVendor']);

    // get all data route
    Route::get('/category', [DatalistController::class, 'data']);
    Route::get('/sub-category', [DatalistController::class, 'subcategorydata']);
    Route::get('/company', [DatalistController::class, 'companydata']);
    Route::get('/product', [DatalistController::class, 'getProduct']);
    Route::get('/productByid/{id}', [DatalistController::class, 'show']);

    // vendor product
    Route::post('/vendor/product', [VendorProductController::class, 'store']);

    // order route
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus']);
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel']);
    Route::post('/order-items/{item}/return', [OrderController::class, 'returnItem']);

    // cart route
    Route::post('/cart/add', [CartController::class, 'addToCart']);
    Route::put('/cart/item/{item}', [CartController::class, 'updateItem']);
    Route::delete('/cart/item/{item}', [CartController::class, 'removeItem']);
    Route::delete('/cart/clear', [CartController::class, 'clearCart']);

    Route::post('/coupon/apply', [CouponController::class, 'apply']);
    Route::post('/subscribe', [SubscriptionController::class, 'subscribe']);
Route::get('/products/latest', [DatalistController::class, 'latestProducts']);
Route::get('/products/search', [DatalistController::class, 'searchProducts']);
Route::get('/products/suggestions', [DatalistController::class, 'suggestions']);
Route::post('/vendor/assign-products', [VendorProductController::class, 'assignProducts']);


 Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread', [NotificationController::class, 'unread']);
    
    Route::post('/notifications', [NotificationController::class, 'store']);
    
    Route::post('/notifications/{id}/read', 
        [NotificationController::class, 'markAsRead']);
    
    Route::post('/notifications/read-all', 
        [NotificationController::class, 'markAllAsRead']);
    
    Route::delete('/notifications/{id}', 
        [NotificationController::class, 'destroy']);


// Protected APIs
Route::middleware('auth:sanctum')->group(function () {
});
