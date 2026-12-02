<?php

use App\Http\Controllers\Admin\AccountController as AdminAccountController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InboxController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// ---- Public pages ----
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/menu', [PageController::class, 'menu'])->name('menu');

Route::get('/search', [ProductController::class, 'search'])->name('search');
Route::get('/category/{category}', [ProductController::class, 'category'])->name('category');
Route::get('/quick-view/{product}', [ProductController::class, 'show'])->whereNumber('product')->name('product.show');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:5,1');

// ---- Only for visitors who are NOT logged in ----
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store')->middleware('throttle:10,1');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store')->middleware('throttle:6,1');
});

// ---- Only for logged-in users ----
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/edit', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/address', [ProfileController::class, 'editAddress'])->name('address.edit');
    Route::put('/profile/address', [ProfileController::class, 'updateAddress'])->name('address.update');

    // cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->whereNumber('cart')->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->whereNumber('cart')->name('cart.destroy');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

    // checkout + orders
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'place'])->name('checkout.place');
    Route::get('/order', [OrderController::class, 'index'])->name('orders');
    Route::get('/order/history', [OrderController::class, 'history'])->name('orders.history');
    Route::patch('/order/{order}/cancel', [OrderController::class, 'cancel'])->whereNumber('order')->name('orders.cancel');

    // messages with the shop
    Route::get('/messages', [InboxController::class, 'index'])->name('inbox');
    Route::post('/messages/{message}/reply', [InboxController::class, 'reply'])->whereNumber('message')->name('inbox.reply')->middleware('throttle:20,1');
});

// ---- Admin panel ----
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.store')->middleware('throttle:5,1');

    Route::middleware(AdminOnly::class)->group(function () {
        Route::redirect('/', '/admin/dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // products (products are hidden, never deleted)
        Route::get('/products', [AdminProductController::class, 'index'])->name('products');
        Route::get('/products/hidden', [AdminProductController::class, 'hidden'])->name('products.hidden');
        Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->whereNumber('product')->name('products.edit');
        Route::patch('/products/{product}', [AdminProductController::class, 'update'])->whereNumber('product')->name('products.update');
        Route::patch('/products/{product}/hide', [AdminProductController::class, 'hide'])->whereNumber('product')->name('products.hide');
        Route::patch('/products/{product}/show', [AdminProductController::class, 'unhide'])->whereNumber('product')->name('products.unhide');

        // orders (orders are cleared into History, never deleted)
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders');
        Route::get('/history', [AdminOrderController::class, 'history'])->name('history');
        Route::patch('/orders/{order}', [AdminOrderController::class, 'update'])->whereNumber('order')->name('orders.update');
        Route::patch('/orders/{order}/clear', [AdminOrderController::class, 'clear'])->whereNumber('order')->name('orders.clear');

        // users + messages
        Route::get('/users', [AdminUserController::class, 'index'])->name('users');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->whereNumber('user')->name('users.destroy');

        Route::get('/messages', [AdminMessageController::class, 'index'])->name('messages');
        Route::post('/messages/{message}/reply', [AdminMessageController::class, 'reply'])->whereNumber('message')->name('messages.reply');
        Route::delete('/messages/{message}', [AdminMessageController::class, 'destroy'])->whereNumber('message')->name('messages.destroy');

        // admin accounts + own profile
        Route::get('/admins', [AdminAccountController::class, 'index'])->name('accounts');
        Route::get('/admins/create', [AdminAccountController::class, 'create'])->name('accounts.create');
        Route::post('/admins', [AdminAccountController::class, 'store'])->name('accounts.store');
        Route::delete('/admins/{admin}', [AdminAccountController::class, 'destroy'])->whereNumber('admin')->name('accounts.destroy');

        Route::get('/profile', [AdminAccountController::class, 'profile'])->name('profile');
        Route::patch('/profile', [AdminAccountController::class, 'updateProfile'])->name('profile.update');
    });
});
