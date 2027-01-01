<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/collar', [PageController::class, 'collar'])->name('collar');
Route::get('/emotions', [PageController::class, 'emotions'])->name('emotions');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::post('/guide-signup', [PageController::class, 'submitLead'])->name('lead.submit');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');

// KovuPet Shop, Cart & Checkout
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/product/{slug}', [ShopController::class, 'show'])->name('shop.product');
Route::get('/cart', [ShopController::class, 'cart'])->name('cart.index');
Route::post('/cart/add', [ShopController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update', [ShopController::class, 'updateCart'])->name('cart.update');
Route::post('/cart/remove', [ShopController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/clear', [ShopController::class, 'clearCart'])->name('cart.clear');
Route::post('/cart/promo', [ShopController::class, 'applyPromo'])->name('cart.promo');
Route::post('/wishlist/toggle', [ShopController::class, 'toggleWishlist'])->name('wishlist.toggle');
Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout.index');
Route::post('/checkout', [ShopController::class, 'placeOrder'])->name('checkout.place');
Route::get('/checkout/confirmation/{orderNumber}', [ShopController::class, 'confirmation'])->name('checkout.confirmation');
