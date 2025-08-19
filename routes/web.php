<?php

use App\Models\Cart;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\ProductVariantController;

Route::controller(FrontController::class)->group(function () {
    Route::get("/", 'home')->name('home');
    Route::get("/shop", 'shop')->name('shop');
    Route::get("/shop/search", 'productsearch')->name('search');
    Route::get("/products/{product}", 'productshow')->name('front.products.show');
    Route::get("/products", 'ViewAllProducts')->name('front.products.index');
    Route::get("/categories", 'ViewAllCategories')->name('front.categories.index');
});


Route::middleware(['auth'])->group(function () {
    //archive Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->controller(ProductController::class)->group(function () {
        Route::get('/products/archive', 'archive')->name('products.archive');
        Route::get('/products/archive/{product}', 'deletedproductshow')->name('products.deletedproductshow');
        Route::patch('/products/{product}/restore', 'restore')->name('products.restore');
        Route::delete('/products/{product}/force-delete', 'forceDelete')->name('products.forceDelete');
    });

    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {


        Route::controller(AdminController::class)->group(function () {

            Route::get('/', 'dashboard')->name('dashboard');
            Route::get('/profile', 'AdminProfileShow')->name('profile.show');
            Route::get('/profile/edit', 'AdminProfileEdit')->name('profile.edit');
            Route::put('/profile/update', 'AdminProfileUpdate')->name('profile.update');
        });
        // Products Routes
        Route::resource('products.variants', ProductVariantController::class)->except('show');
        Route::resource('products', ProductController::class);
        // Category Route
        Route::resource('categories', CategoryController::class)->except('show');

        Route::resource('coupons', CouponController::class)->except(['show']);
        // Site Settings Routes
        Route::get('/settings', [SettingController::class, 'index'])->name('settings');
        Route::put('/settings/update', [SettingController::class, 'update'])->name('settings.update');
    });





    // User Routes
    Route::name('user.')->middleware('role:user')->group(function () {
        Route::prefix('user')->controller(UserController::class)->group(function () {

            Route::get('/', 'dashboard')->name('dashboard');
            Route::get('/profile', 'UserProfileShow')->name('profile.show');
            Route::get('/profile/edit', 'UserProfileEdit')->name('profile.edit');
            Route::put('/profile/update', 'UserProfileUpdate')->name('profile.update');
        });

        Route::post('/products/{product}/review', [ReviewController::class, 'store'])->name('products.review');
    });

    Route::controller(CartController::class)->group(function () {
        Route::get('/cart', 'index')->name('cart.index');
        Route::patch('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');
        Route::post('cart/add/{product}', 'addtocart')->name('cart.add');
        Route::delete('/cart/remove/{product}', 'removefromcart')->name('cart.remove');
    });

    Route::controller(WishlistController::class)->group(function () {
        Route::get('wishlist/', 'index')->name('wishlist.index');
        Route::post('/wishlist/add/{product:id}',  'toggle')->name('wishlist.toggle');
    });
    Route::controller(CouponController::class)->group(function () {
        Route::post('/apply-coupon',  'apply')->name('apply.coupon');
        Route::get('/remove-coupon',  'remove')->name('remove.coupon');
    });




    // Seller Routes
    Route::prefix('seller')->name('seller.')->middleware('role:seller')->group(function () {
        Route::controller(SellerController::class)->group(function () {

            Route::get('/', 'dashboard')->name('dashboard');
            Route::get('/profile', 'SellerProfileShow')->name('profile.show');
            Route::get('/profile/edit', 'SellerProfileEdit')->name('profile.edit');
            Route::put('/profile/update', 'SellerProfileUpdate')->name('profile.update');
        });
        // يمكن إضافة المزيد من مسارات البائع هنا
    });
});
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__ . '/auth.php';
