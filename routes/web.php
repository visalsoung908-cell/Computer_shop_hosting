<?php

use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeliveryMethodController;
use App\Http\Controllers\Admin\ModelController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderNotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfilesController;
use App\Http\Controllers\Website\HomeController as WebsiteHomeController;
use App\Http\Controllers\WishlistController;
use App\Model\DeliveryMethod;
use App\Services\PayWayService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| TEST PAYWAY
|--------------------------------------------------------------------------
*/

Route::get('/test-payway/{tranId}', function (
    $tranId,
    PayWayService $payWayService
) {
    try {

        $result = $payWayService->checkTransaction($tranId);

        return response()->json([
            'success' => true,
            'result' => $result,
        ]);
    } catch (\Throwable $e) {

        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
        ], 500);
    }
});


/*
|--------------------------------------------------------------------------
| WEBSITE HOME
|--------------------------------------------------------------------------
*/

Route::get(
    '/',
    [WebsiteHomeController::class, 'index']
)->name('website.home');


/*
|--------------------------------------------------------------------------
| BRANDS
|--------------------------------------------------------------------------
*/

Route::get(
    '/brands',
    [BrandController::class, 'index']
)->name('brands.index');

Route::get(
    '/brands2',
    [BrandController::class, 'index2']
)->name('brands.index2');

Route::get(
    '/brands/{id}',
    [BrandController::class, 'show']
)->name('brands.show');

Route::get('/search', [ProductController::class, 'search'])
    ->name('website.search');

Route::get('/search/live', [ProductController::class, 'liveSearch'])
    ->name('website.search.live');
/*
|--------------------------------------------------------------------------
| PRODUCTS
|--------------------------------------------------------------------------
*/

Route::get('/products', [ProductController::class, 'index'])
    ->name('website.products.index');
Route::get('/products2', [ProductController::class, 'index2'])
    ->name('website.products.index2');
Route::get(
    '/products/{id}',
    [ProductController::class, 'show']
)->name('website.product-detail');


/*
|--------------------------------------------------------------------------
| CATEGORIES
|--------------------------------------------------------------------------
*/

Route::get(
    '/categories',
    [CategoryController::class, 'index']
)->name('categories.index');

Route::get(
    '/categories2',
    [CategoryController::class, 'index2']
)->name('categories.index2');

Route::get(
    '/categories/{id}',
    [CategoryController::class, 'show']
)->name('categories.show');


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Auth::routes();


/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get(
    '/home',
    [HomeController::class, 'index']
)->name('home');


/*
|--------------------------------------------------------------------------
| CART
|--------------------------------------------------------------------------
*/

/*
| Add Product To Cart
*/

Route::post(
    '/cart/add/{id}',
    [CartController::class, 'add']
)->name('cart.add');


/*
| Update Cart Quantity
*/

Route::put(
    '/cart/update/{id}',
    [CartController::class, 'update']
)->name('cart.update');


/*
| Remove Cart Product
*/

Route::delete(
    '/cart/remove/{id}',
    [CartController::class, 'remove']
)->name('cart.remove');


/*
| Cart Sidebar
*/

Route::get(
    '/cart/sidebar',
    [CartController::class, 'sidebar']
)->name('cart.sidebar');


/*
| Full Cart
*/

Route::get(
    '/cart',
    [CartController::class, 'index']
)->name('website.cart');


/*
|--------------------------------------------------------------------------
| WISHLIST
|--------------------------------------------------------------------------
*/

Route::get(
    '/wishlist',
    [WishlistController::class, 'index']
)->name('website.wishlist');

Route::post(
    '/wishlist/toggle/{id}',
    [WishlistController::class, 'toggle']
)->name('wishlist.toggle');


/*
|--------------------------------------------------------------------------
| CUSTOMER AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {


    /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    /*
    | Mark all notifications as read
    |
    | Example:
    | /notifications/mark-read?redirect=/
    */

    Route::post(
        '/notifications/mark-read',
        [OrderNotificationController::class, 'markRead']
    )->name('notifications.markRead');


    /*
    | Mark one notification as read
    */

    Route::get(
        '/notifications/{notification}/read',
        [OrderNotificationController::class, 'read']
    )->name('notifications.read');


    /*
    |--------------------------------------------------------------------------
    | CHECKOUT
    |--------------------------------------------------------------------------
    */

    Route::get('/checkout', function () {

        $deliveryMethods = DeliveryMethod::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('website.checkout', compact('deliveryMethods'));
    })->name('website.checkout');


    /*
    |--------------------------------------------------------------------------
    | CREATE ORDER
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/orders',
        [OrderController::class, 'store']
    )->name('orders.store');


    /*
    |--------------------------------------------------------------------------
    | MY ORDERS
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/my-orders',
        [OrderController::class, 'index']
    )->name('website.orders');


    /*
    |--------------------------------------------------------------------------
    | ORDER DETAIL
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/my-orders/{id}',
        [OrderController::class, 'show']
    )->name('website.order-detail');


    /*
    |--------------------------------------------------------------------------
    | ORDER TRACKING
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/my-orders/{id}/tracking',
        [OrderController::class, 'tracking']
    )->name('website.order-tracking');


    /*
    |--------------------------------------------------------------------------
    | PAYMENT PAGE
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/orders/{order}/payment',
        [PaymentController::class, 'show']
    )->name('orders.payment.show');


    /*
    |--------------------------------------------------------------------------
    | GENERATE ABA QR
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/orders/{order}/payment/qr',
        [PaymentController::class, 'createQr']
    )->name('orders.payment.qr');


    /*
    |--------------------------------------------------------------------------
    | PAYMENT STATUS
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/orders/{order}/payment/status',
        [PaymentController::class, 'paymentStatus']
    )->name('orders.payment.status');
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('website.profile.index');

    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('website.profile.edit');

    Route::put('/profile/update', [ProfileController::class, 'update'])
        ->name('website.profile.update');


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */
});


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'admin'
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/profiles', [ProfilesController::class, 'index'])
            ->name('profiles.index');

        Route::put('/profiles', [ProfilesController::class, 'update'])
            ->name('profiles.update');
        /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

        Route::get(
            '/dashboard',
            [DashboardController::class, 'index']
        )->name('dashboard');


        /*
    |--------------------------------------------------------------------------
    | CATEGORIES
    |--------------------------------------------------------------------------
    */

        Route::resource(
            'categories',
            AdminCategoryController::class
        );


        /*
    |--------------------------------------------------------------------------
    | BRANDS
    |--------------------------------------------------------------------------
    */

        Route::resource(
            'brands',
            AdminBrandController::class
        );

        Route::resource('delivery-methods', DeliveryMethodController::class);
        /*
    |--------------------------------------------------------------------------
    | MODELS
    |--------------------------------------------------------------------------
    */

        Route::resource(
            'models',
            ModelController::class
        );


        /*
    |--------------------------------------------------------------------------
    | CUSTOMERS
    |--------------------------------------------------------------------------
    */

        Route::resource(
            'customers',
            CustomerController::class
        );


        /*
    |--------------------------------------------------------------------------
    | PRODUCTS
    |--------------------------------------------------------------------------
    */

        Route::resource(
            'products',
            AdminProductController::class
        );


        /*
    |--------------------------------------------------------------------------
    | ORDERS
    |--------------------------------------------------------------------------
    */

        Route::resource(
            'orders',
            AdminOrderController::class
        );


        /*
    |--------------------------------------------------------------------------
    | UPDATE ORDER STATUS
    |--------------------------------------------------------------------------
    */

        Route::put(
            '/orders/{order}/status',
            [AdminOrderController::class, 'updateStatus']
        )->name('orders.updateStatus');
    });
