<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\PackingtypeController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\PowerController;
use App\Http\Controllers\SoltcompositionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CommissionController;
// use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;

// Route::middleware(['auth'])->group(function () {

// Route::get('/login', [AuthController::class, 'loginview'])->name('loginform');
// Main dashboard redirect

// });

// Route::get('/dashboard', function () {
//     return view('dashboard.index');
// });


// Auth Routes
Route::get('/login', [AuthController::class, 'loginView'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerView'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/change-password', [AuthController::class, 'changePassword'])->name('password.change');
    Route::post('/logout', [AuthController::class, 'logout']);

    // product category
    Route::get('/product/category', [ProductCategoryController::class, 'index'])->name('category.index');
    Route::post('/product/category', [ProductCategoryController::class, 'store'])->name('category.store');
    Route::get('product/category/{id}/edit', [ProductCategoryController::class, 'edit'])->name('category.edit');
    Route::put('product/category/{id}', [ProductCategoryController::class, 'update'])->name('category.update');
    Route::delete('product/category/{id}', [ProductCategoryController::class, 'destroy'])->name('category.destroy');
    Route::get('categories/data', [ProductCategoryController::class, 'data'])
        ->name('categories.data');

    // product sub category
    Route::get('/product/sub-category', [SubCategoryController::class, 'index'])->name('subcategory.index');
    Route::post('/product/sub-category', [SubCategoryController::class, 'store'])->name('subcategory.store');
    Route::get('product/sub-category/{id}/edit', [SubCategoryController::class, 'edit'])->name('subcategory.edit');
    Route::put('product/sub-category/{id}', [SubCategoryController::class, 'update'])->name('subcategory.update');
    Route::delete('product/sub-category/{id}', [SubCategoryController::class, 'destroy'])->name('subcategory.destroy');

    //master product
    Route::resource('company', CompanyController::class);
    Route::resource('packingtype', PackingtypeController::class);
    Route::resource('unit', UnitController::class);
    Route::resource('power', PowerController::class);
    Route::resource('soltcomposition', SoltcompositionController::class);

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/products/{id}/view', [ProductController::class, 'view'])->name('products.view');
    Route::post('/product-image-delete', [ProductController::class, 'deleteImage'])->name('product.image.delete');
    Route::get('/product-filter', [ProductController::class, 'filter'])->name('product.filter');
    Route::get('/get-subcategories', [ProductController::class, 'getSubcategory'])
        ->name('getSubcategory');





    // Vendor Products
    Route::get('/products/{productId}/vendors', [ProductController::class, 'vendorProducts'])->name('products.vendor-products');

    // Search
    Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
    Route::get('/products/category/{categoryId}', [ProductController::class, 'byCategory'])->name('products.by-category');
    Route::get('/products/suggestions', [ProductController::class, 'suggestions'])->name('products.suggestions');
    Route::get('/products/export', [ProductController::class, 'export'])->name('products.export');
    // Additional product routes
    Route::post('/products/{product}/duplicate', [ProductController::class, 'duplicate'])->name('products.duplicate');
    Route::get('/products/{product}/images', [ProductController::class, 'images'])->name('products.images');
    Route::get('/products/{product}/activity-log', [ProductController::class, 'activityLog'])->name('products.activity-log');
    Route::get('/get-sub-categories/{category_id}', [ProductController::class, 'getSubCategories']);



    // Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    // Route::get('/dashboard', [DashboardController::class, 'adminDashboard']);

    // // Role-specific dashboards
    // Route::get('/dashboard/admin', [DashboardController::class, 'adminDashboard'])->name('dashboard.admin');
    // Route::get('/dashboard/buyer', [DashboardController::class, 'buyerDashboard'])->name('dashboard.buyer');
    // Route::get('/dashboard/vendor', [DashboardController::class, 'vendorDashboard'])->name('dashboard.vendor');
    // Route::get('/dashboard/operations', [DashboardController::class, 'operationsDashboard'])->name('dashboard.operations');



    // Admin Routes
    // Route::middleware(['role:admin|super_admin'])->group(function () {
    //     // Users
    //     // Route::resource('users', UserController::class);
    //     // Route::get('users/data', [UserController::class, 'getData'])->name('users.data');

    //     // Buyers
    //     Route::resource('buyers', BuyerController::class);
    //     Route::post('buyers/{id}/verify', [BuyerController::class, 'verify'])->name('buyers.verify');

    //     // Vendors
    //     Route::resource('vendors', VendorController::class);
    //     Route::post('vendors/{id}/verify', [VendorController::class, 'verify'])->name('vendors.verify');
    //     Route::post('vendors/{id}/preferred', [VendorController::class, 'markAsPreferred'])->name('vendors.preferred');

    //     // Categories
    //     // Route::resource('categories', CategoryController::class);
    //     // Route::get('categories/data', [CategoryController::class, 'getData'])->name('categories.data');

    //     // Commissions
    //     // Route::resource('commissions', CommissionController::class);
    //     // Route::get('commissions/data', [CommissionController::class, 'getData'])->name('commissions.data');
    //     // Route::post('commissions/bulk-upload', [CommissionController::class, 'bulkUpload'])->name('commissions.bulk-upload');
    //     // Route::get('commissions/template', [CommissionController::class, 'downloadTemplate'])->name('commissions.template');
    // });


    // Orders
    Route::resource('orders', OrderController::class);
    Route::get('orders/data', [OrderController::class, 'getData'])->name('orders.data');
    Route::post('orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::get(
        '/orders/stats',
        [OrderController::class, 'stats']
    )->name('orders.stats');
    Route::get(
        '/orders/export',
        [OrderController::class, 'export']
    )->name('orders.export');


    // Cart (buyer only)
    // Route::middleware(['role:buyer'])->group(function () {
    //     Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    //     Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    //     Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    //     Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
    //     Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
    //     Route::post('/cart/validate', [CartController::class, 'validate'])->name('cart.validate');
    //     Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
    // });

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/unread', [NotificationController::class, 'unread'])->name('notifications.unread');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');



    /*
|--------------------------------------------------------------------------
| Buyers & Vendors
|--------------------------------------------------------------------------
*/
    Route::resource('buyers', App\Http\Controllers\BuyerController::class);
    Route::resource('vendors', App\Http\Controllers\VendorController::class);


    /*
|--------------------------------------------------------------------------
| Reports
|--------------------------------------------------------------------------
*/
    Route::prefix('reports')->name('reports.')->group(function () {

        Route::get('/', [App\Http\Controllers\ReportController::class, 'index'])
            ->name('index');

        Route::get('/sales', [App\Http\Controllers\ReportController::class, 'sales'])
            ->name('sales');

        Route::get('/purchase', [App\Http\Controllers\ReportController::class, 'purchase'])
            ->name('purchase');

        Route::get('/stock', [App\Http\Controllers\ReportController::class, 'stock'])
            ->name('stock');
    });


    /*
|--------------------------------------------------------------------------
| Super Admin (System Settings)
|--------------------------------------------------------------------------
*/
    Route::get('/admin/system-settings', [App\Http\Controllers\SystemSettingController::class, 'index']);
    Route::resource('/admin/users', App\Http\Controllers\AdminUserController::class);

    Route::put('/admin/system-settings', [SystemSettingController::class, 'update'])
        ->name('admin.settings.update');

    Route::patch(
        'users/{user}/toggle-status',
        [AdminUserController::class, 'toggleStatus']
    )
        ->name('admin.users.toggle');

    Route::patch(
        'buyers/{buyer}/toggle-status',
        [BuyerController::class, 'toggleStatus']
    )->name('buyers.toggle-status');


    Route::patch(
        'vendors/{vendor}/toggle-status',
        [VendorController::class, 'toggleStatus']
    )->name('vendors.toggle-status');

    Route::prefix('reports')->name('reports.')->group(function () {

        Route::get('/', [ReportController::class, 'index'])
            ->name('index');

        Route::get('/sales', [ReportController::class, 'sales'])
            ->name('sales');

        Route::get('/purchase', [ReportController::class, 'purchase'])
            ->name('purchase');

        Route::get('/stock', [ReportController::class, 'stock'])
            ->name('stock');
    });




    Route::post('/company/import', [CompanyController::class, 'import'])
        ->name('company.import');
    Route::post('/company/template', [CompanyController::class, 'template'])
        ->name('company.template');


    Route::post('/category/import', [ProductCategoryController::class, 'import'])
        ->name('category.import');

    Route::get('/category/template', [ProductCategoryController::class, 'template'])
        ->name('category.template');


    Route::post('/sub-category/import', [SubCategoryController::class, 'import'])
        ->name('subcategory.import');

    Route::get('/sub-category/template', [SubCategoryController::class, 'template'])
        ->name('subcategory.template');



    Route::post('/product/import', [ProductController::class, 'import'])
        ->name('product.import');

    Route::get('/product/template', [ProductController::class, 'template'])
        ->name('product.template');


    Route::post('/packing-type/import', [PackingTypeController::class, 'import'])
        ->name('packingtype.import');

    Route::get('/packing-type/template', [PackingTypeController::class, 'template'])
        ->name('packingtype.template');

    Route::post('/soltcomposition/import', [SoltcompositionController::class, 'import'])
        ->name('soltcomposition.import');

    Route::get('/soltcomposition/template', [SoltcompositionController::class, 'template'])
        ->name('soltcomposition.template');


    Route::post('/power/import', [PowerController::class, 'import'])
        ->name('power.import');

    Route::get('/power/template', [PowerController::class, 'template'])
        ->name('power.template');


    Route::post('/unit/import', [UnitController::class, 'import'])
        ->name('unit.import');

    Route::get('/unit/template', [UnitController::class, 'template'])
        ->name('unit.template');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
