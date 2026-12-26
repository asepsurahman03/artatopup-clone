<?php

use App\Http\Controllers\ApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Root redirects cleanly to /id just like https://artatopup.id -> https://artatopup.id/id
Route::get('/', fn () => redirect('/id'));

// Fallback non-prefixed footer shortcuts (matching live footer hrefs like /about, /services, /reviews)
Route::get('/check-transaction', fn () => redirect('/id/check-transaction'));
Route::get('/services', fn () => redirect('/id/services'));
Route::get('/reviews', fn () => redirect('/id/reviews'));
Route::get('/products', fn () => redirect('/id/products'));
Route::get('/check-region-ml', fn () => redirect('/id/check-region-ml'));
Route::get('/minigames', fn () => redirect('/id/minigames'));
Route::get('/about', fn () => redirect('/id/about'));
Route::get('/terms-and-conditions', fn () => redirect('/id/terms-and-conditions'));
Route::get('/privacy-policy', fn () => redirect('/id/privacy-policy'));
Route::get('/support', fn () => redirect('/id/support'));
Route::get('/support/faq', fn () => redirect('/id/support/faq'));
Route::get('/news', fn () => redirect('/id/news'));
Route::get('/auth/login', fn () => redirect('/id/auth/login'));
Route::get('/auth/register', fn () => redirect('/id/auth/register'));
Route::get('/login', fn () => redirect('/id/auth/login'))->name('login');

// JSON AJAX endpoints for interactive order flow & live search
Route::post('/api/search', [HomeController::class, 'apiSearch'])->name('api.search');
Route::post('/api/check-nickname', [OrderController::class, 'checkNickname'])->name('api.check-nickname');
Route::post('/api/check-promo', [OrderController::class, 'checkPromo'])->name('api.check-promo');

// Provider Webhooks (Tripay & Digiflazz)
Route::post('/api/webhook/tripay', [ApiController::class, 'tripayWebhook'])->name('webhook.tripay');
Route::post('/api/webhook/digiflazz', [ApiController::class, 'digiflazzWebhook'])->name('webhook.digiflazz');

// Reseller H2H API v1 (Authenticated via X-API-Key / Bearer Token)
Route::prefix('api/v1')->group(function () {
    Route::get('/profile', [ApiController::class, 'v1Profile']);
    Route::get('/services', [ApiController::class, 'v1Services']);
    Route::post('/order', [ApiController::class, 'v1Order']);
    Route::post('/status', [ApiController::class, 'v1Status']);
});

// Localized Routes (/id, /en, /my, /sg, /th, /vi, /ph, /jp)
Route::prefix('{locale}')
    ->where(['locale' => 'id|en|my|sg|th|vi|ph|jp'])
    ->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/products', [HomeController::class, 'allProducts'])->name('products.all');

        // Game Top-Up Order & Live Invoice
        Route::get('/beli/{slug}', [OrderController::class, 'show'])->name('order.show');
        Route::post('/order', [OrderController::class, 'store'])->name('order.store');
        Route::get('/invoice/{invoice}', [OrderController::class, 'invoice'])->name('order.invoice');
        Route::post('/invoice/{invoice}/simulate-pay', [OrderController::class, 'simulatePayment'])->name('order.simulate-pay');
        Route::post('/invoice/{invoice}/review', [OrderController::class, 'submitReview'])->name('order.review');

        // Utility & Secondary Pages
        Route::get('/check-transaction', [PageController::class, 'checkTransaction'])->name('check.transaction');
        Route::get('/services', [PageController::class, 'services'])->name('services');
        Route::match(['get', 'post'], '/check-region-ml', [PageController::class, 'checkRegionMl'])->name('check.region.ml');
        Route::get('/calculator/{type}', [PageController::class, 'calculator'])->name('calculator');
        Route::get('/reviews', [PageController::class, 'reviews'])->name('reviews');

        // Informational Pages
        Route::get('/about', [PageController::class, 'infoPage'])->defaults('page', 'about');
        Route::get('/privacy-policy', [PageController::class, 'infoPage'])->defaults('page', 'privacy-policy');
        Route::get('/terms-and-conditions', [PageController::class, 'infoPage'])->defaults('page', 'terms-and-conditions');
        Route::get('/support', [PageController::class, 'infoPage'])->defaults('page', 'support');
        Route::get('/support/faq', [PageController::class, 'infoPage'])->defaults('page', 'faq');
        Route::get('/news', [PageController::class, 'infoPage'])->defaults('page', 'news');
        Route::get('/minigames', [PageController::class, 'infoPage'])->defaults('page', 'minigames');
        Route::get('/api-docs', [PageController::class, 'infoPage'])->defaults('page', 'api-docs');

        // Auth Routes
        Route::get('/auth/login', [AuthController::class, 'showLogin'])->name('auth.login');
        Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login.submit');
        Route::get('/auth/register', [AuthController::class, 'showRegister'])->name('auth.register');
        Route::post('/auth/register', [AuthController::class, 'register'])->name('auth.register.submit');
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

        // Member Dashboard & Admin CMS
        Route::middleware('auth')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
            Route::post('/dashboard/topup', [DashboardController::class, 'topupBalance'])->name('dashboard.topup');
            Route::post('/dashboard/tier', [DashboardController::class, 'upgradeTier'])->name('dashboard.tier');
            Route::post('/dashboard/api-key/regenerate', [DashboardController::class, 'regenerateApiKey'])->name('dashboard.apikey.regenerate');

            Route::get('/admin', [DashboardController::class, 'admin'])->name('admin');
            Route::post('/admin/toggle-flash-sale', [DashboardController::class, 'toggleFlashSale'])->name('admin.flash-sale');
            Route::post('/admin/api-settings', [DashboardController::class, 'saveApiSettings'])->name('admin.api-settings');
            Route::post('/admin/orders/{order}/status', [DashboardController::class, 'updateOrderStatus'])->name('admin.order.status');
            Route::post('/admin/promos', [DashboardController::class, 'storePromo'])->name('admin.promo.store');
        });
    });
