<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/collar', [PageController::class, 'collar'])->name('collar');
Route::get('/emotions', [PageController::class, 'emotions'])->name('emotions');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::post('/guide-signup', [PageController::class, 'submitLead'])->name('lead.submit');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');
