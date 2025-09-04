<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DealsController;
use App\Http\Controllers\NewProductsController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\WomenShoesController;

Route::get('/shoes/women', [WomenShoesController::class, 'index'])
    ->name('shoes.women');
// دعم روابط قديمة بالمفرد
Route::redirect('/c/perfume/{tail?}', '/c/perfumes/{tail}', 301)
    ->where('tail', '.*');

// routes/web.php
Route::get('/p/{slug}', [ProductController::class, 'show'])->name('product.show');

Route::get('/', function () {
    return view('home'); // صفحتك الرئيسية الحالية
});

// صفحة جذور التصنيفات
Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

// يمسك أي مسار تحت /c/… بجميع المستويات
Route::get('/c/{path?}', [CategoryController::class, 'show'])
    ->where('path', '.*')
    ->name('categories.show');
Route::get('/c/{main}/{gender}/{slug}', [CategoryController::class, 'show'])
    ->name('category.show');
// routes/web.php
Route::get('/p/{slug}', [\App\Http\Controllers\ProductController::class, 'show'])
     ->name('product.show');

Route::get('/c/perfume/{tail?}', function ($tail = null) {
    return redirect('/c/perfumes' . ($tail ? "/$tail" : ''), 301);
})->where('tail', '.*');
// /c/health/...  ->  /c/sporthealth/health/...
Route::get('/c/health/{tail?}', function ($tail = null) {
    return redirect('/c/sporthealth/health' . ($tail ? "/$tail" : ''), 301);
})->where('tail', '.*');

// /c/sport/...   ->  /c/sporthealth/sport/...
Route::get('/c/sport/{tail?}', function ($tail = null) {
    return redirect('/c/sporthealth/sport' . ($tail ? "/$tail" : ''), 301);
})->where('tail', '.*');

// اختياري: علشان أشياء المفروشات القصيرة مثل /c/home/blankets
Route::get('/c/home/{leaf}', function ($leaf) {
    $furniture = ['curtains','bath','towels','tables','blankets','decor','baskets','pillows'];
    if (in_array($leaf, $furniture, true)) {
        return redirect("/c/home/furniture/$leaf", 301);
    }
    abort(404);
});
// -------- Home (المنزل والحديقة) --------
Route::get('/c/home/{leaf}', function ($leaf) {
    // مفروشات
    if (in_array($leaf, ['curtains','bath','towels','tables','blankets','decor','baskets','pillows'])) {
        return redirect("/c/home/furniture/{$leaf}");
    }
    // اكسسوارات المنزل
    if (in_array($leaf, ['office','kitchen','cleaning'])) {
        return redirect("/c/home/accessories/{$leaf}");
    }
    // الإنارة والحديقة
    if (in_array($leaf, ['lighting','garden','pets','appliances'])) {
        return redirect("/c/home/garden/{$leaf}");
    }
    abort(404);
});

// -------- Sport & Health (الرياضة و الصحة) --------
Route::get('/c/sporthealth/{leaf}', function ($leaf) {
    if (in_array($leaf, ['shakers','supplements','home-gym','football','other'])) {
        return redirect("/c/sporthealth/sport/{$leaf}");
    }
    if (in_array($leaf, ['braces','massage','personal','pillows','insoles','supplies'])) {
        return redirect("/c/sporthealth/health/{$leaf}");
    }
    abort(404);
});

// -------- Bags (شنط واكسسوارات) --------
Route::get('/c/bags/{leaf}', function ($leaf) {
    if (in_array($leaf, ['wallets-men','belts','sunglasses'])) {
        return redirect("/c/bags/men/{$leaf}");
    }
    if (in_array($leaf, ['shoulder','laptop','sport','wallets-women','accessories-women'])) {
        return redirect("/c/bags/women/{$leaf}");
    }
    if (in_array($leaf, ['school','stationery','others'])) {
        return redirect("/c/bags/school/{$leaf}");
    }
    abort(404);
});
Route::get('/c', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/c/{path}', [CategoryController::class, 'show'])->where('path', '.*');

// يلتقط أي عمق لمسار التصنيف مثل shoes / shoes/men / shoes/men/sport ...
Route::get('/c',                [\App\Http\Controllers\CategoryController::class, 'index'])->name('categories.index');
Route::get('/c/{path}',         [\App\Http\Controllers\CategoryController::class, 'show'])
     ->where('path', '.*')
     ->name('categories.show');
Route::get('/p/{slug}', [ProductController::class, 'show'])->name('product.show');

Route::get('/brands/{brand:slug}', [BrandController::class, 'show'])->name('brands.show');

Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
Route::get('/search', [SearchController::class, 'index'])->name('search');

Route::get('/', function () {
    return view('home');
});
Route::get('/deals', [DealsController::class, 'index'])->name('deals.index');
Route::get('/new-products', [NewProductsController::class, 'index'])
     ->name('new.index');
     // صفحة سياسات الشركة
Route::view('/policies', 'content.policies')->name('policies');

Route::get('/cart/count', function () {
    // استبدلها بطريقتك: من الـ Session أو الـ DB أو الـ Cart package
    $count = session('cart_count', 0);
    return response()->json(['count' => (int) $count]);
})->name('cart.count');

Route::view('/faq', 'content.faq')->name('faq');
Route::get('/cart', fn () => 'Cart placeholder')->name('cart.index');
