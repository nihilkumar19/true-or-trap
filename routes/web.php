<?php

use Illuminate\Support\Facades\Route;

/* =======================
    ADMIN CONTROLLERS
======================= */
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ArticleOfferController;
use App\Http\Controllers\Admin\OfferCommentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\NewsletterController as AdminNewsletterController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\SubscriptionPlanController;
use App\Http\Controllers\Admin\AdminSubscriptionController;

/* =======================
    FRONTEND CONTROLLERS
======================= */
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\CategoryController as FrontCategoryController;
use App\Http\Controllers\Frontend\OfferController as FrontOfferController;
use App\Http\Controllers\Frontend\ListingController as FrontListingController;
use App\Http\Controllers\Frontend\OfferCommentController as FrontOfferCommentController;
use App\Http\Controllers\Frontend\NewsletterController as FrontNewsletterController;
use App\Http\Controllers\Frontend\SubscriptionController;
use App\Http\Controllers\Frontend\PageController;

/* =======================
    AUTH CONTROLLERS
======================= */
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\PhoneController;


/* ======================================================
    ADMIN ROUTES
====================================================== */
Route::prefix('admin')->name('admin.')->group(function () {

    // Admin Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth:admin')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // CRUD
        Route::resource('categories', CategoryController::class);
        Route::resource('offers', ArticleOfferController::class);
        Route::resource('banners', BannerController::class)->except(['show']);
        Route::resource('plans', SubscriptionPlanController::class)->except(['show']);

        // Subscription admin approval
        Route::get('subscriptions', [AdminSubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::post('subscriptions/{id}/approve', [AdminSubscriptionController::class, 'approve'])->name('subscriptions.approve');
        Route::post('subscriptions/{id}/reject', [AdminSubscriptionController::class, 'reject'])->name('subscriptions.reject');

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

        // Newsletter
        Route::get('newsletters', [AdminNewsletterController::class, 'index'])->name('newsletters.index');
        Route::delete('newsletters/{newsletter}', [AdminNewsletterController::class, 'destroy'])->name('newsletters.destroy');
    });
});


/* ======================================================
    FRONTEND ROUTES
====================================================== */

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Category
Route::get('/category/{slug}', [FrontCategoryController::class, 'show'])->name('category.show');

// Offer Detail
Route::get('/offer/{category}/{slug}', [FrontOfferController::class, 'show'])->name('offer.view');

// Offer Comment
Route::post('/offer/{offer}/comment', [FrontOfferCommentController::class, 'store'])
    ->middleware('auth')
    ->name('offer.comment.store');

// Newsletter
Route::get('/subscribe', fn() => view('frontend.subscribe'));
Route::post('/subscribe', [FrontNewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// Offer Listing
Route::get('/offers', [FrontListingController::class, 'index'])->name('offers.index');

// Static Pages
Route::get('/about', [PageController::class, 'about'])->name('page.about');
Route::get('/terms', [PageController::class, 'terms'])->name('page.terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('page.privacy');
Route::get('/contact', [PageController::class, 'contact'])->name('page.contact');


/* ======================================================
    AUTH ROUTES
====================================================== */

// Google OAuth
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

// Phone Verification
Route::get('/verify-phone', [PhoneController::class, 'showForm'])->middleware('auth');
Route::post('/verify-phone', [PhoneController::class, 'savePhone'])->middleware('auth');

// Default login redirect → Google login
Route::get('/login', fn() => redirect()->route('google.login'))->name('login');

// Logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->middleware('auth')->name('user.logout');


/* ======================================================
    SUBSCRIPTION SYSTEM (USER SIDE)
====================================================== */

// Show all plans
Route::get('/plans', [SubscriptionController::class, 'index'])->name('plans.index');

// Step 1 → Show purchase page
Route::get('/plans/{plan}/purchase', [SubscriptionController::class, 'purchasePage'])
    ->name('plans.purchase')
    ->middleware('auth');

// Step 2 → Confirm purchase
Route::post('/plans/{plan}/purchase-confirm', [SubscriptionController::class, 'purchaseConfirm'])
    ->name('plans.purchase.confirm')
    ->middleware('auth');

// User current plan page
Route::get('/my-plan', [SubscriptionController::class, 'myPlan'])
    ->name('user.myplan')
    ->middleware('auth');
