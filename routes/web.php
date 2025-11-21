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
use App\Http\Controllers\Frontend\CategoryController as FrontCategoryController;
use App\Http\Controllers\Frontend\ListingController as FrontListingController;
use App\Http\Controllers\Frontend\OfferCommentController as FrontOfferCommentController;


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

        // Dashboard + Logout Routes
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Categories CRUD 
        Route::resource('categories', CategoryController::class);

        // Subcategories CRUD 
        Route::resource('subcategories', SubCategoryController::class);

        // Offers CRUD 
        Route::resource('offers', ArticleOfferController::class);

        // Comments Management
        Route::get('comments', [OfferCommentController::class, 'index'])->name('comments.index');
        Route::patch('comments/{comment}', [OfferCommentController::class, 'update'])->name('comments.update');
        Route::delete('comments/{comment}', [OfferCommentController::class, 'destroy'])->name('comments.destroy');

        // Users Management
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::patch('users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Settings Management
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('settings/update-password', [SettingController::class, 'updatePassword'])->name('settings.updatePassword');

        // Newsletters Management
        Route::get('newsletters', [AdminNewsletterController::class, 'index'])->name('newsletters.index');
        Route::delete('newsletters/{newsletter}', [AdminNewsletterController::class, 'destroy'])->name('newsletters.destroy');

        // Banners (CRUD) - Excluding 'show' Route
        Route::resource('banners', BannerController::class)->except(['show']);
    });
});


// ===========================
// FRONTEND ROUTES
// ===========================

// 1. Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// 2. Category (must be before offer)
Route::get('/category/{slug}', [FrontCategoryController::class, 'show'])->name('category.show');

// 3. Offer Page
Route::get('/offer/{category}/{slug}', [FrontOfferController::class, 'show'])->name('offer.view');

// 3b. Offer Comment Submit (frontend)
Route::post('/offer/{offer}/comment', [FrontOfferCommentController::class, 'store'])
    ->name('offer.comment.store');

// 4. Newsletter
Route::get('/subscribe', function () { return view('frontend.subscribe'); });
Route::post('/subscribe', [FrontNewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// 5. Listing
Route::get('/offers', [FrontListingController::class, 'index'])->name('offers.index');

// 6. Static Pages
Route::get('/about', [PageController::class, 'about'])->name('page.about');
Route::get('/terms', [PageController::class, 'terms'])->name('page.terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('page.privacy');
Route::get('/contact', [PageController::class, 'contact'])->name('page.contact');


