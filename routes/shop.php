<?php

use App\Http\Controllers\Shop\ContactController;
use App\Http\Controllers\Shop\FeedbackController;
use App\Http\Controllers\Shop\HomeController;
use App\Http\Controllers\Shop\ProductController;
use App\Http\Controllers\Shop\ReviewController;
use App\Http\Controllers\Shop\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('shop.home');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('shop.robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('shop.sitemap');

Route::get('/produk', [ProductController::class, 'index'])->name('shop.products.index');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('shop.products.show');
Route::get('/produk/{product}/ulasan', [ReviewController::class, 'product'])->name('shop.products.reviews');
Route::post('/produk/{product}/ulasan', [ReviewController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('shop.reviews.store');

Route::get('/ulasan', [ReviewController::class, 'index'])->name('shop.reviews.index');

Route::post('/kontak', [FeedbackController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('shop.feedback.store');

Route::get('/kontak', ContactController::class)->name('shop.contact');
