<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\SetorController;
use App\Http\Controllers\StaffLoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::view('/', 'welcome');

Route::get('/kalkulator', [PageController::class, 'kalkulator']);
Route::get('/peta', [PageController::class, 'peta']);
Route::get('/berita', [PageController::class, 'berita']);
Route::get('/berita/{slug}', [PageController::class, 'beritaShow']);

Route::get('/marketplace', [MarketplaceController::class, 'index']);
Route::get('/produk/{product}', [MarketplaceController::class, 'show']);

Route::get('/reward', [RewardController::class, 'index']);

// Chatbot: dibatasi 12 pesan per menit per IP
Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->middleware('throttle:12,1');

// Webhook Midtrans (tanpa login; diverifikasi dengan signature).
// Jangan lupa kecualikan dari CSRF di bootstrap/app.php.
Route::post('/midtrans/notification', [PaymentController::class, 'notification']);

/*
|--------------------------------------------------------------------------
| Tamu (belum login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');

    Route::get('/auth/google', [GoogleAuthController::class, 'redirect']);
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);

    // Portal petugas (QR). Dibatasi 5 percobaan per menit.
    Route::get('/login-petugas', [StaffLoginController::class, 'show']);
    Route::post('/login-petugas/scan', [StaffLoginController::class, 'scan'])->middleware('throttle:5,1');
});

/*
|--------------------------------------------------------------------------
| Wajib login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Profil & riwayat
    Route::get('/profil', [ProfileController::class, 'show']);
    Route::post('/notif/baca', [ProfileController::class, 'markNotificationsRead']);
    Route::delete('/transaksi/{transaction}/hapus', [ProfileController::class, 'hideTransaction']);
    Route::delete('/order/{order}/hapus', [ProfileController::class, 'hideOrder']);

    // Checkout & pembayaran
    Route::get('/checkout/{product}', [CheckoutController::class, 'show']);
    Route::post('/checkout/{product}', [CheckoutController::class, 'store']);
    Route::get('/order/{order}/bayar', [PaymentController::class, 'resume']);
    Route::get('/payment-success/{order}', [PaymentController::class, 'finish']);
    Route::post('/order/{order}/cancel', [OrderController::class, 'cancel']);

    // Setor sampah & reward
    Route::get('/setor', [SetorController::class, 'index']);
    Route::post('/setor/submit', [SetorController::class, 'store']);
    Route::post('/reward/tukar', [RewardController::class, 'redeem']);
});
