<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\ArticleOfferController;
use App\Http\Controllers\Admin\OfferCommentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\NewsletterController as AdminNewsletterController; // ✅ correct namespace alias
use App\Http\Controllers\Frontend\OfferController as FrontOfferController;
use App\Http\Controllers\Frontend\NewsletterController as FrontNewsletterController; // ✅ frontend alias

Route::get('/', function () {
    return view('welcome');
});

// ===========================
// ADMIN ROUTES
// ===========================
Route::prefix('admin')->name('admin.')->group(function () {

    // 🔐 LOGIN ROUTES
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // ✅ PROTECTED ROUTES (requires admin authentication)
    Route::middleware('auth:admin')->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Categories CRUD
        Route::resource('categories', CategoryController::class);

        // Subcategories CRUD
        Route::resource('subcategories', SubCategoryController::class);

        // Offers CRUD
        Route::resource('offers', ArticleOfferController::class);

        // Comments (index / update / delete)
        Route::get('comments', [OfferCommentController::class, 'index'])->name('comments.index');
        Route::patch('comments/{comment}', [OfferCommentController::class, 'update'])->name('comments.update');
        Route::delete('comments/{comment}', [OfferCommentController::class, 'destroy'])->name('comments.destroy');

        // Users Management
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::patch('users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Site Settings
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('settings/update-password', [SettingController::class, 'updatePassword'])->name('settings.updatePassword');

        // ✅ Admin Newsletter (view + delete)
        Route::get('newsletters', [AdminNewsletterController::class, 'index'])->name('newsletters.index');
        Route::delete('newsletters/{newsletter}', [AdminNewsletterController::class, 'destroy'])->name('newsletters.destroy');

        // Banner Management
        Route::resource('banners', \App\Http\Controllers\Admin\BannerController::class)->except(['show']);
    });
});

// ===========================
// FRONTEND ROUTES
// ===========================
Route::get('/offer/{category}/{slug}', [FrontOfferController::class, 'show'])->name('offer.view');


// GET route — to show the subscription page
Route::get('/subscribe', function () {
    return view('frontend.subscribe');
});

// POST route — to handle form submission
Route::post('/subscribe', [FrontNewsletterController::class, 'subscribe'])
    ->name('newsletter.subscribe');
