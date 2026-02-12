<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\BuyerAddressController;
use App\Http\Controllers\VendorAddressController;
use App\Http\Controllers\VendorBankDetailController;
use App\Http\Controllers\VendorIntegrationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\SystemSettingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VendorProductController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

// Public routes
Route::get('/login', [AuthController::class, 'loginview'])->name('login');
Route::get('/register', [AuthController::class, 'registerview'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
Route::get('/category', function () {
    return view('p_category');
})->name('category');

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    // Buyer routes
    Route::prefix('buyer')->group(function () {
        Route::get('/profile', [BuyerController::class, 'getBuyerByUser']);
        Route::put('/profile', [BuyerController::class, 'updateBuyerProfile']);
        Route::get('/stats', [BuyerController::class, 'getBuyerStats']);
        Route::get('/addresses', [BuyerAddressController::class, 'getUserAddresses']);
        Route::post('/addresses', [BuyerAddressController::class, 'addUserAddress']);
        Route::put('/addresses/{id}/default', [BuyerAddressController::class, 'setDefaultAddress']);
        Route::apiResource('addresses', BuyerAddressController::class)->except(['index', 'store']);
    });

    // Vendor routes
    Route::prefix('vendor')->group(function () {
        Route::get('/profile', [VendorController::class, 'getVendorProfile']);
        Route::put('/profile', [VendorController::class, 'updateVendorProfile']);
        Route::get('/stats', [VendorController::class, 'getVendorStats']);
        Route::get('/products', [VendorProductController::class, 'getUserProducts']);
        Route::apiResource('addresses', VendorAddressController::class);
        Route::apiResource('bank-details', VendorBankDetailController::class);
        Route::apiResource('integration', VendorIntegrationController::class);
    });

    // Product routes
    Route::get('/products/search', [ProductController::class, 'searchProducts']);
    Route::get('/products/suggestions', [ProductController::class, 'getProductSuggestions']);
    Route::get('/products/category/{categoryId}', [ProductController::class, 'getProductsByCategory']);
    Route::get('/products/{id}/vendors', [ProductController::class, 'getVendorProducts']);
    Route::apiResource('products', ProductController::class);

    // Cart routes
    Route::get('/cart', [CartController::class, 'getCart']);
    Route::get('/cart/count', [CartController::class, 'getCartCount']);
    Route::post('/cart/add', [CartController::class, 'addToCart']);
    Route::post('/cart/validate', [CartController::class, 'validateCart']);
    Route::put('/cart/{itemId}', [CartController::class, 'updateCartItem']);
    Route::delete('/cart/{itemId}', [CartController::class, 'removeFromCart']);
    Route::delete('/cart', [CartController::class, 'clearCart']);

    // Order routes
    Route::post('/orders/create-from-cart', [OrderController::class, 'createFromCart']);
    Route::get('/orders/my-orders', [OrderController::class, 'getBuyerOrders']);
    Route::get('/orders/vendor-orders', [OrderController::class, 'getVendorOrders']);
    Route::get('/orders/stats', [OrderController::class, 'getOrderStats']);
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancelOrder']);
    Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus']);
    Route::apiResource('orders', OrderController::class);

    // Notification routes
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread', [NotificationController::class, 'getUnread']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::delete('/notifications', [NotificationController::class, 'clearAll']);

    // Admin routes
    Route::middleware(['role:admin|super_admin'])->group(function () {
        Route::apiResource('admin/buyers', BuyerController::class);
        Route::apiResource('admin/vendors', VendorController::class);
        Route::apiResource('admin/categories', ProductCategoryController::class);
        Route::post('admin/buyers/{id}/verify', [BuyerController::class, 'verify']);
        Route::post('admin/vendors/{id}/verify', [VendorController::class, 'verify']);
        Route::post('admin/vendors/{id}/preferred', [VendorController::class, 'markAsPreferred']);
    });

    // Super admin routes
    Route::middleware(['role:super_admin'])->group(function () {
        Route::apiResource('admin/system-settings', SystemSettingController::class);
        Route::apiResource('admin/users', AdminController::class);
    });
});

// Public product routes
Route::get('/public/products', [ProductController::class, 'index']);
Route::get('/public/products/{id}', [ProductController::class, 'show']);
Route::get('/public/vendors', [VendorController::class, 'index']);
Route::get('/public/vendors/{id}', [VendorController::class, 'show']);
Route::get('/public/categories', [ProductCategoryController::class, 'index']);
