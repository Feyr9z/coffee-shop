<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Shop;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');

// Menu Routes (Public)
Route::get('/menu', [Shop\MenuController::class, 'index'])->name('menu.index');
Route::post('/menu/{menuItem}/cart', [Shop\CartController::class, 'store'])->name('cart.store');
Route::get('/menu/{category:slug}', [Shop\MenuController::class, 'category'])->name('menu.category');
Route::put('/cart/{cartItem}', [Shop\CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cartItem}', [Shop\CartController::class, 'destroy'])->name('cart.destroy');
Route::post('/cart/add', [Shop\CartController::class, 'add'])->name('cart.add');
Route::get('/orders', [Shop\OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/{order}', [Shop\OrderController::class, 'show'])->name('orders.show');
Route::patch('/orders/{order}/status', [Shop\OrderController::class, 'updateStatus'])->name('orders.update-status');
Route::get('/checkout', [Shop\CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [Shop\CheckoutController::class, 'store'])->name('checkout.store');
Route::delete('/cart', [Shop\CartController::class, 'clear'])->name('cart.clear');

// Newsletter Route
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// Authentication Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard Route
    Route::get('/dashboard', function () {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('menu.index');
    })->name('dashboard');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Reservation Routes
    Route::get('/reservation', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show'])->name('reservations.show');

     // Cart Routes
    // Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    // Route::post('/cart/{menuItem}', [CartController::class, 'store'])->name('cart.store');
    // Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    // Route::put('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    // Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout Routes
    // Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    // Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Order Routes
    // Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    // Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    // Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');

    // Review Routes
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('products', Admin\ProductController::class);
        Route::resource('categories', Admin\CategoryController::class);
        Route::resource('menu-items', Admin\MenuItemController::class);
        Route::resource('orders', Admin\OrderController::class);
        Route::patch('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::resource('tables', Admin\TableController::class);
        Route::patch('/tables/{table}/status', [Admin\TableController::class, 'updateStatus'])->name('tables.update-status');
        Route::resource('bookings', Admin\BookingController::class);
        Route::resource('users', Admin\UserController::class);
        Route::resource('reservations', Admin\ReservationController::class);

        // Payment Routes
        Route::get('orders/{order}/payments/create', [Admin\PaymentController::class, 'create'])->name('payments.create');
        Route::post('orders/{order}/payments', [Admin\PaymentController::class, 'store'])->name('payments.store');
        Route::get('payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
        Route::get('payments/{payment}', [Admin\PaymentController::class, 'show'])->name('payments.show');
        Route::get('payments/{payment}/invoice', [Admin\PaymentController::class, 'generateInvoice'])->name('payments.invoice');

        // Report Routes
        Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/generate', [Admin\ReportController::class, 'generate'])->name('reports.generate');

        Route::get('/reservations/{reservation}', [Admin\ReservationController::class, 'show'])
        ->name('reservations.show');
        Route::patch('/reservations/{reservation}/status', [Admin\ReservationController::class, 'updateStatus'])
        ->name('reservations.update-status');
    });
});

// Shop Routes
Route::middleware(['auth', 'customer'])->group(function () {
    Route::prefix('shop')->name('shop.')->group(function () {
        Route::get('/cart', [Shop\CartController::class, 'index'])->name('cart.index');
        Route::post('/cart/add/{product}', [Shop\CartController::class, 'add'])->name('cart.add');
        Route::delete('/cart/remove/{product}', [Shop\CartController::class, 'remove'])->name('cart.remove');

        Route::resource('orders', Shop\OrderController::class);
        Route::resource('bookings', Shop\BookingController::class);
    });
});

require __DIR__.'/auth.php';
