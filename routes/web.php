<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PromotionController;

// =====================================================
// HALAMAN UTAMA TRIPORA
// =====================================================

Route::view('/', 'splash-screen')->name('home');
Route::view('/home', 'home')->name('home.page');


// =====================================================
// HALAMAN WEBSITE TRIPORA
// =====================================================

$pages = [
    'destination',
    'experience',
    'promo',
    'gallery',
    'contact',
    'booking',
    'vehicle-rental',
    'payment',
    'payment-detail',
    'bank-transfer',
    'account',
    'mytrip',
    'wishlist',
];

foreach ($pages as $page) {
    Route::view("/{$page}", $page)->name($page);

    Route::redirect("/{$page}.html", "/{$page}");
}


// =====================================================
// TRAVEL HISTORY
// =====================================================

Route::view('/history', 'travel-history')->name('history');
Route::redirect('/history.html', '/history');


// =====================================================
// HELP CENTER
// =====================================================

Route::view('/help', 'help-center')->name('help');
Route::redirect('/help-center', '/help');
Route::redirect('/help-center.html', '/help');


// =====================================================
// SETTINGS PENGGUNA
// =====================================================

Route::view('/account/settings', 'user-settings')->name('user.settings');


// =====================================================
// ALIAS EXPERIENCE
// =====================================================

Route::redirect('/experiences', '/experience');
Route::redirect('/experiences.html', '/experience');


// =====================================================
// LOGIN DAN SIGNUP PENGGUNA
// =====================================================

Route::view('/login-choice', 'login-choice')
    ->name('login-choice');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Signup
Route::get('/signup', [AuthController::class, 'showSignup'])
    ->name('signup');

Route::post('/signup', [AuthController::class, 'signup'])
    ->name('signup.process');

// Logout Pengguna
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// =====================================================
// ADMIN TRIPORA
// =====================================================

Route::prefix('admin')->name('admin.')->group(function () {

    // ADMIN WELCOME
    Route::get('/', function () {
        return redirect()->route('admin.login');
    })->name('welcome');


    // LOGIN ADMIN
    Route::get('/login', [AdminController::class, 'login'])
        ->name('login');

    Route::post('/login', [AdminController::class, 'loginProcess'])
        ->name('login.process');


    // DASHBOARD
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('dashboard');


    
    // DESTINATIONS
    Route::get('/destinations', [AdminController::class, 'destinations'])
        ->name('destinations');

    Route::get('/destinations/create', [AdminController::class, 'createDestination'])
        ->name('destinations.create');

    Route::post('/destinations', [AdminController::class, 'storeDestination'])
        ->name('destinations.store');

    // EDIT DESTINATION
    Route::get('/destinations/{id}/edit', [AdminController::class, 'editDestination'])
        ->name('destinations.edit');

    // UPDATE DESTINATION
    Route::put('/destinations/{id}', [AdminController::class, 'updateDestination'])
        ->name('destinations.update');

    // DELETE DESTINATION
    Route::delete('/destinations/{id}', [AdminController::class, 'deleteDestination'])
        ->name('destinations.delete');


    // GALLERY
    Route::view('/gallery', 'admin.gallery')
        ->name('gallery');


    // USERS
    Route::view('/users', 'admin.users')
        ->name('users');


    // SETTINGS ADMIN
    Route::view('/settings', 'admin.settings')
        ->name('settings');

    // ==========================================
    // PROMOTIONS
    // ==========================================

    Route::get('/promotions', [PromotionController::class, 'promotions'])
        ->name('promotions');

    // ADD PROMOTION
    Route::get('/promotions/create', [PromotionController::class, 'createPromotion'])
        ->name('promotions.create');

    Route::post('/promotions', [PromotionController::class, 'storePromotion'])
        ->name('promotions.store');

    // EDIT PROMOTION
    Route::get('/promotions/{id}/edit', [PromotionController::class, 'editPromotion'])
        ->name('promotions.edit');

    // UPDATE PROMOTION
    Route::put('/promotions/{id}', [PromotionController::class, 'updatePromotion'])
        ->name('promotions.update');

    // DELETE PROMOTION
    Route::delete('/promotions/{id}', [PromotionController::class, 'deletePromotion'])
        ->name('promotions.delete');

    // TOGGLE STATUS PROMOTION
    Route::patch('/promotions/{id}/toggle', [PromotionController::class, 'togglePromotion'])
        ->name('promotions.toggle');



    // ACCOUNT ADMIN
    Route::get('/account', [AdminController::class, 'account'])
        ->name('account');

    Route::put('/account', [AdminController::class, 'updateAccount'])
        ->name('account.update');

});