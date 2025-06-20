<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Shop;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Landing Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::controller(PageController::class)->group(function () {
    Route::get('/about', 'about')->name('about');
    Route::get('/gallery', 'gallery')->name('gallery');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'submitContact')->name('contact.submit');
});

// Public Menu Routes
Route::controller(Shop\MenuController::class)->group(function () {
    Route::get('/menu', 'index')->name('menu.index');
    Route::get('/menu/{category:slug}', 'category')->name('menu.category');
});

// Newsletter
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])
    ->name('newsletter.subscribe');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    // Dashboard Redirect
    Route::get('/dashboard', function () {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('menu.index');
    })->name('dashboard');

    // Profile Management
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    // Ratings
    Route::post('/ratings', [Shop\RatingController::class, 'store'])->name('ratings.store');
});

/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'customer'])->group(function () {
    // Cart Management
    Route::controller(Shop\CartController::class)->group(function () {
        Route::get('/cart', 'index')->name('cart.index');
        Route::post('/cart/{menuItem}/cart', 'store')->name('cart.store');
        Route::put('/cart/{cartItem}', 'update')->name('cart.update');
        Route::delete('/cart/{cartItem}', 'destroy')->name('cart.destroy');
        Route::post('/cart/add', 'add')->name('cart.add');
        Route::delete('/cart', 'clear')->name('cart.clear');
    });

    // Checkout Process
    Route::controller(Shop\CheckoutController::class)->group(function () {
        Route::get('/checkout', 'index')->name('checkout.index');
        Route::post('/checkout', 'store')->name('checkout.store');
    });

    // Customer Orders
    Route::controller(Shop\OrderController::class)->group(function () {
        Route::get('/orders', 'index')->name('orders.index');
        Route::get('/orders/{order}', 'show')->name('orders.show');
        Route::patch('/orders/{order}/status', 'updateStatus')->name('orders.update-status');
        Route::post('/orders/{order}/cancel', 'cancel')->name('orders.cancel');
    });

    // Reservations
    Route::controller(Shop\ReservationController::class)->group(function () {
        Route::get('/reservations', 'index')->name('reservations.index');
        Route::get('/reservations/create', 'create')->name('reservations.create');
        Route::post('/reservations', 'store')->name('reservations.store');
        Route::get('/reservations/{reservation}', 'show')->name('reservations.show');
    });

    // Payment Processing
    Route::get('/payment/{order}/process', [Shop\PaymentController::class, 'process'])->name('payment.process');
    Route::post('/payment/notification', [Shop\PaymentController::class, 'notification'])->name('payment.notification');

    // Reservation Payment Processing
    Route::controller(Shop\ReservationPaymentController::class)->group(function () {
        Route::get('/reservation/{reservation}/payment', 'process')->name('reservation.payment.process')
            ->middleware(['web', 'auth'])
            ->missing(function () {
                \Log::error('Reservation not found when accessing payment page');
                return redirect()->route('reservations.index')->with('error', 'Reservation not found.');
            });
        Route::post('/reservation/payment/notification', 'notification')->name('reservation.payment.notification');
        Route::get('/reservation/payment/finish', 'finish')->name('reservation.payment.finish');
    });

    // Reservation Payment Processing
    Route::get('/reservation/{reservation}/payment', [ReservationPaymentController::class, 'process'])->name('reservation.payment.process');
    Route::post('/reservation/payment/notification', [ReservationPaymentController::class, 'notification'])->name('reservation.payment.notification');
    Route::get('/reservation/payment/finish', [ReservationPaymentController::class, 'finish'])->name('reservation.payment.finish');

     // Reservations
    Route::controller(Shop\ReservationController::class)->group(function () {
        Route::get('/reservations', 'index')->name('reservations.index');
        Route::get('/reservations/create', 'create')->name('reservations.create');
        Route::post('/reservations', 'store')->name('reservations.store');
        Route::get('/reservations/{reservation}', 'show')->name('reservations.show');
        Route::post('/reservations/{reservation}/cancel', 'cancel')->name('reservations.cancel');
        Route::get('/reservations/time-slots', 'timeSlots')->name('reservations.time-slots');
    });

    // Reservation Payments
    Route::controller(ReservationPaymentController::class)->group(function () {
        Route::get('/reservations/{reservation}/payment', 'process')
            ->name('reservations.payment.process');
        Route::get('/reservations/payment/finish', 'finish')
            ->name('reservations.payment.finish');
        // Route::get('/reservations/payment/error', 'error')
        //     ->name('reservations.payment.error');
        Route::get('/reservations/payment/cancel', 'cancel')
            ->name('reservations.payment.cancel');
        Route::post('/reservations/payment/notification', 'notification')
            ->name('reservations.payment.notification')
            ->withoutMiddleware(['web', 'auth']);
    });

    Route::get('/reservations/payment/error', [ReservationPaymentController::class, 'error'])
    ->name('reservations.payment.error');

    // Payment Routes
    Route::group(['prefix' => 'payments', 'as' => 'payment.'], function () {
        Route::get('/process/{order}', [Shop\PaymentController::class, 'process'])->name('process');
        Route::get('/finish', [Shop\PaymentController::class, 'finish'])->name('finish');
        Route::get('/error', [Shop\PaymentController::class, 'error'])->name('error');
        Route::get('/cancel', [Shop\PaymentController::class, 'cancel'])->name('cancel');
        Route::get('/status/{order}', [Shop\PaymentController::class, 'checkStatus'])->name('status');
    });
});

// Payment Webhook (No Auth Required)
Route::post('payments/notification', [Shop\PaymentController::class, 'notification'])
    ->name('payment.notification')
    ->withoutMiddleware(['web', 'csrf']);

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->name('admin.')->prefix('admin')->group(function () {
        // Dashboard
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Resource Controllers
        Route::resources([
            'menu-items' => Admin\MenuItemController::class,
            'categories' => Admin\CategoryController::class,
            'orders' => Admin\OrderController::class,
            'tables' => Admin\TableController::class,
            'bookings' => Admin\BookingController::class,
            'users' => Admin\UserController::class,
            'reservations' => Admin\ReservationController::class,
        ]);

        // Table Management
        Route::controller(Admin\TableController::class)->group(function () {
            Route::patch('/tables/{table}/status', 'updateStatus')->name('tables.update-status');
            Route::patch('/admin/tables/{table}/status', 'updateStatus')->name('admin.tables.update-status');
        });

        // Order Management
        Route::patch('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])
            ->name('orders.update-status');

        // Reservation Management
        Route::controller(Admin\ReservationController::class)->group(function () {
            Route::get('/reservations/{reservation}', 'show')->name('reservations.show');
            Route::patch('/reservations/{reservation}/status', 'updateStatus')
                ->name('reservations.update-status');
        });

        // Payment Management
        Route::controller(Admin\PaymentController::class)->group(function () {
            Route::get('payments', 'index')->name('payments.index');
            Route::get('payments/{payment}', 'show')->name('payments.show');
            Route::get('orders/{order}/payments/create', 'create')->name('payments.create');
            Route::post('orders/{order}/payments', 'store')->name('payments.store');
            Route::get('payments/{payment}/invoice', 'generateInvoice')->name('payments.invoice');
        });

        // Reports
        Route::controller(Admin\ReportController::class)->group(function () {
            Route::get('/reports', 'index')->name('reports.index');
            Route::post('/reports/generate', 'generate')->name('reports.generate');
        });
    });

// Authentication Routes
require __DIR__.'/auth.php';

// End of routes
