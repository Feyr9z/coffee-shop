<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Shop;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('menu.index');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
       Route::get('/dashboard', function () {
        return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('products', Admin\ProductController::class);

        Route::resource('categories', Admin\CategoryController::class);

        Route::resource('orders', Admin\OrderController::class);
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');

        Route::resource('tables', Admin\TableController::class);
        Route::patch('/tables/{table}/status', [Admin\TableController::class, 'updateStatus'])->name('tables.update-status');

        Route::resource('bookings', Admin\BookingController::class);

        Route::resource('users', Admin\UserController::class);

        Route::resource('reservations', Admin\ReservationController::class);

        Route::get('orders/{order}/payments/create', [Admin\PaymentController::class, 'create'])->name('payments.create');
        Route::post('orders/{order}/payments', [Admin\PaymentController::class, 'store'])->name('payments.store');
        Route::get('payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
        Route::get('payments/{payment}', [Admin\PaymentController::class, 'show'])->name('payments.show');
        // Optional: route untuk generate invoice
        Route::get('payments/{payment}/invoice', [Admin\PaymentController::class, 'generateInvoice'])->name('payments.invoice');

        Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/generate', [Admin\ReportController::class, 'generate'])->name('reports.generate');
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

// Routes yang memerlukan login
Route::middleware(['auth'])->group(function () {
    Route::get('/reservation', [ReservationController::class, 'index'])->name('reservation');
    Route::post('/reservation', [ReservationController::class, 'store']);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

// Menu Routes (Public)
Route::get('/menu', [Shop\MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{category:slug}', [Shop\MenuController::class, 'category'])->name('menu.category');


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/reservation', [ReservationController::class, 'index'])->name('reservation');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

require __DIR__.'/auth.php';
