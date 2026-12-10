<?php

use App\Http\Controllers\Admin\ShipmentController as AdminShipmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [PageController::class, 'landing'])->name('landing');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->middleware('throttle:10,1');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/onboarding/{step}', [OnboardingController::class, 'show'])->whereIn('step', ['1', '2', '3'])->name('onboarding');
    Route::post('/onboarding/skip', [OnboardingController::class, 'skip'])->name('onboarding.skip');

    Route::get('/home', [PageController::class, 'home'])->name('home');
    Route::get('/promo', [PageController::class, 'promo'])->name('promo');

    Route::get('/paket', [PackageController::class, 'index'])->name('packages.index');
    Route::get('/paket/{pet}', [PackageController::class, 'pet'])->name('packages.pet');
    Route::get('/paket/{pet}/{tier}', [PackageController::class, 'show'])->whereIn('tier', ['basic', 'happy', 'premium'])->name('packages.show');

    Route::get('/produk', [ProductController::class, 'index'])->name('products.index');

    Route::controller(CartController::class)->prefix('keranjang')->name('cart.')->group(function () {
        Route::get('/', 'show')->name('show');
        Route::post('/paket/{package}', 'setPackage')->name('package');
        Route::delete('/paket', 'removePackage')->name('package.remove');
        Route::patch('/durasi', 'setMonths')->name('months');
        Route::post('/produk/{product}', 'addProduct')->name('product.add');
        Route::patch('/produk/{product}', 'updateProduct')->name('product.update');
        Route::delete('/produk/{product}', 'removeProduct')->name('product.remove');
        Route::post('/voucher', 'applyVoucher')->name('voucher');
        Route::delete('/voucher', 'removeVoucher')->name('voucher.remove');
    });

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::patch('/checkout/pengiriman', [CheckoutController::class, 'shipping'])->name('checkout.shipping');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pembayaran/{order}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/pembayaran/{order}', [PaymentController::class, 'pay'])->name('payment.pay');
    Route::get('/pembayaran/{order}/berhasil', [PaymentController::class, 'success'])->name('payment.success');

    Route::get('/langganan', [SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::post('/langganan/{subscription}/jeda', [SubscriptionController::class, 'pause'])->name('subscriptions.pause');
    Route::post('/langganan/{subscription}/lanjutkan', [SubscriptionController::class, 'resume'])->name('subscriptions.resume');
    Route::post('/langganan/{subscription}/batalkan', [SubscriptionController::class, 'cancel'])->name('subscriptions.cancel');

    Route::get('/tracking/{shipment}', [TrackingController::class, 'show'])->name('tracking.show');

    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifikasi/{id}', [NotificationController::class, 'open'])->name('notifications.open');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminShipmentController::class, 'index'])->name('shipments.index');
        Route::post('/pengiriman/proses-jadwal', [AdminShipmentController::class, 'processDue'])->name('shipments.process-due');
        Route::patch('/pengiriman/{shipment}', [AdminShipmentController::class, 'advance'])->name('shipments.advance');
    });
});
