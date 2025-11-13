<?php

use Illuminate\Support\Facades\Route;

// Admin Controllers
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\ArticleOfferController;
use App\Http\Controllers\Admin\OfferCommentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\NewsletterController as AdminNewsletterController;
use App\Http\Controllers\Admin\BannerController;   // ✅ FIXED

// Frontend Controllers
use App\Http\Controllers\Frontend\OfferController as FrontOfferController;
use App\Http\Controllers\Frontend\NewsletterController as FrontNewsletterController;
use App\Http\Controllers\Frontend\HomeController ;  // ✅ FIXED;
use App\Http\Controllers\Frontend\PageController;  // ✅ FIXED;

Route::get('/', function () {
    return view('welcome');
});


// ===========================
// ADMIN ROUTES
// ===========================
Route::prefix('admin')->name('admin.')->group(function () {

    // 🔐 Login Routes
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Protected Admin Routes
    Route::middleware('auth:admin')->group(function () {

        // Dashboard + Logout
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Categories CRUD
        Route::resource('categories', CategoryController::class);

        // Subcategories CRUD
        Route::resource('subcategories', SubCategoryController::class);

        // Offers CRUD
        Route::resource('offers', ArticleOfferController::class);

        // Comments
        Route::get('comments', [OfferCommentController::class, 'index'])->name('comments.index');
        Route::patch('comments/{comment}', [OfferCommentController::class, 'update'])->name('comments.update');
        Route::delete('comments/{comment}', [OfferCommentController::class, 'destroy'])->name('comments.destroy');

        // Users
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::patch('users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Settings
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('settings/update-password', [SettingController::class, 'updatePassword'])->name('settings.updatePassword');

        // Newsletters
        Route::get('newsletters', [AdminNewsletterController::class, 'index'])->name('newsletters.index');
        Route::delete('newsletters/{newsletter}', [AdminNewsletterController::class, 'destroy'])->name('newsletters.destroy');

        // Banners (CRUD)
        Route::resource('banners', BannerController::class)->except(['show']);
    });
});


// ===========================
// FRONTEND ROUTES
// ===========================

// SEO Friendly Offer Page
Route::get('/offer/{category}/{slug}', [FrontOfferController::class, 'show'])
    ->name('offer.view');

// Newsletter Subscribe Page (GET)
Route::get('/subscribe', function () {
    return view('frontend.subscribe');
});

// Newsletter Submit (POST)
Route::post('/subscribe', [FrontNewsletterController::class, 'subscribe'])
    ->name('newsletter.subscribe');

//Home Page Bannners
Route::get('/', [HomeController::class, 'index'])->name('home');

// Static Legal Pages
Route::get('/about', [PageController::class, 'about'])->name('page.about');
Route::get('/terms', [PageController::class, 'terms'])->name('page.terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('page.privacy');
Route::get('/contact', [PageController::class, 'contact'])->name('page.contact');

