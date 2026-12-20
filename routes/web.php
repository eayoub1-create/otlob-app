<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;

// 1. الصفحات الثابتة مجمعة باستخدام Route::controller
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

// صفحة رابعة باستخدام Route::view
Route::view('/faq', 'pages.faq')->name('faq');

// 2. العنصر الرئيسي (الوجبات) باستخدام Route::resource مع only
Route::resource('products', ProductController::class)->only(['index', 'show']);

// 3. المطلب الإضافي (البونص): فلترة حسب التصنيف مع قيد whereIn
Route::get('/products/category/{name}', [ProductController::class, 'category'])
    ->whereIn('name', ['برجر', 'بيتزا', 'شاورما'])
    ->name('products.category');

// 4. صفحة الخطأ 404 باستخدام Route::fallback
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});