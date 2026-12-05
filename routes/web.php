<<<<<<< HEAD

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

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
// File: resources/views/travel-history.blade.php
// =====================================================

Route::view('/history', 'travel-history')->name('history');
Route::redirect('/history.html', '/history');


// =====================================================
// HELP CENTER
// File: resources/views/help.blade.php
// =====================================================

Route::view('/help', 'help-center')->name('help');
Route::redirect('/help-center', '/help');
Route::redirect('/help-center.html', '/help');


// =====================================================
// SETTINGS PENGGUNA
// File: resources/views/user-settings.blade.php
// URL: /account/settings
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


    // GALLERY
    Route::view('/gallery', 'admin.gallery')
        ->name('gallery');


    // USERS
    Route::view('/users', 'admin.users')
        ->name('users');


    // SETTINGS ADMIN
    Route::view('/settings', 'admin.settings')
        ->name('settings');


    // PROMOTIONS
    Route::view('/promotions', 'admin.promo')
        ->name('promotions');


    // ACCOUNT ADMIN
    Route::get('/account', [AdminController::class, 'account'])
        ->name('account');

    Route::put('/account', [AdminController::class, 'updateAccount'])
        ->name('account.update');

});
=======
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/promo', 'promo')->name('promo');
>>>>>>> 6d09f88c9e19e035105fba3022e69f5dbede1b23
