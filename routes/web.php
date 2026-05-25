<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PublicDiskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public disk files (product images — admin + storefront)
Route::get('/disk/public/{path}', [PublicDiskController::class, 'show'])
    ->where('path', '.*')
    ->name('disk.public');

// Legacy /storage URLs (redirect to route-based URLs)
Route::get('/storage/{path}', function (string $path) {
    return redirect()->route('disk.public', ['path' => $path], 301);
})->where('path', '.*');

// Frontend Pages
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/catalog', [PageController::class, 'catalog'])->name('catalog');
Route::get('/electrical-services', [PageController::class, 'electricalServices'])->name('electrical-services');
Route::get('/fireplaces', [PageController::class, 'fireplaces'])->name('fireplaces');
Route::get('/categories/{slug}', [PageController::class, 'category'])->name('category');
Route::get('/catalog/{slug}', [PageController::class, 'product'])->name('product');

// Contact Form Submission
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Customer account (storefront — separate from Filament /admin)
Route::prefix('account')->name('account.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AccountController::class, 'showLogin'])->name('login');
        Route::post('/login', [AccountController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
        Route::get('/register', [AccountController::class, 'showRegister'])->name('register');
        Route::post('/register', [AccountController::class, 'register'])->middleware('throttle:5,1')->name('register.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [AccountController::class, 'logout'])->name('logout');
    });
});
