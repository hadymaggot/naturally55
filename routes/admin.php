<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

Route::resource('produk', ProductController::class)
    ->parameters(['produk' => 'product'])
    ->except('show')
    ->names('products');

Route::resource('kategori', CategoryController::class)
    ->parameters(['kategori' => 'category'])
    ->except('show')
    ->names('categories');

Route::get('feedback', [FeedbackController::class, 'index'])->name('feedback.index');

Route::get('pengaturan', [SettingController::class, 'edit'])->name('settings.edit');
Route::put('pengaturan', [SettingController::class, 'update'])->name('settings.update');
