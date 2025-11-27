<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| ADMIN CONTROLLERS
|--------------------------------------------------------------------------
*/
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
use App\Http\Controllers\Admin\SellerRequestController;
use App\Http\Controllers\Admin\ReportAdminController;
use App\Http\Controllers\Admin\SubscriptionAdminController;

/*
|--------------------------------------------------------------------------
| FRONTEND CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Frontend\SellerController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\CategoryController as FrontCategoryController;
use App\Http\Controllers\Frontend\OfferController as FrontOfferController;
use App\Http\Controllers\Frontend\ListingController as FrontListingController;
use App\Http\Controllers\Frontend\OfferCommentController as FrontOfferCommentController;
use App\Http\Controllers\Frontend\NewsletterController as FrontNewsletterController;
use App\Http\Controllers\Frontend\SubscriptionController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\ReportController;

/*
|--------------------------------------------------------------------------
| AUTH CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\PhoneController;


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth:admin')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Resources
        Route::resource('categories', CategoryController::class);
        Route::resource('offers', ArticleOfferController::class);
        Route::resource('banners', BannerController::class)->except(['show']);
        Route::resource('plans', SubscriptionPlanController::class)->except(['show']);

        // Newsletter
        Route::get('newsletters', [AdminNewsletterController::class, 'index'])->name('newsletters.index');
        Route::delete('newsletters/{newsletter}', [AdminNewsletterController::class, 'destroy'])->name('newsletters.destroy');

        // Offer Comments
        Route::get('comments', [OfferCommentController::class, 'index'])->name('comments.index');
        Route::patch('comments/{comment}', [OfferCommentController::class, 'update'])->name('comments.update');
        Route::delete('comments/{comment}', [OfferCommentController::class, 'destroy'])->name('comments.destroy');

        // Users
        Route::resource('users', UserController::class)->only(['index','update','destroy']);

        // Settings
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('settings/update-password', [SettingController::class, 'updatePassword'])->name('settings.updatePassword');

        // Reports (Admin Panel)
        Route::resource('reports', ReportAdminController::class)->except(['create','store']);
        Route::get('reports/{id}/convert', [ReportAdminController::class, 'convert'])->name('reports.convert');

        // Seller Collaboration Requests
        Route::resource('seller-requests', SellerRequestController::class)->except(['create','store','edit']);

        // Subscription Management (Admin)
        Route::resource('subscriptions', SubscriptionAdminController::class)->only(['index','show','update','destroy']);
        Route::post('subscriptions/{id}/approve', [AdminSubscriptionController::class, 'approve'])->name('subscriptions.approve');
        Route::post('subscriptions/{id}/reject', [AdminSubscriptionController::class, 'reject'])->name('subscriptions.reject');
    });
});


/*
|--------------------------------------------------------------------------
| FRONTEND ROUTES
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Categories
Route::get('/category/{slug}', [FrontCategoryController::class, 'show'])->name('category.show');

// Offers
Route::get('/offer/{category}/{slug}', [FrontOfferController::class, 'show'])->name('offer.view');

// Offer Comment (requires login)
Route::post('/offer/{offer}/comment', [FrontOfferCommentController::class, 'store'])
    ->middleware('auth')
    ->name('offer.comment.store');

// Newsletter
Route::view('/subscribe', 'frontend.subscribe');
Route::post('/subscribe', [FrontNewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// Offers Listing
Route::get('/offers', [FrontListingController::class, 'index'])->name('offers.index');

// Pages
Route::get('/about', [PageController::class, 'about'])->name('page.about');
Route::get('/terms', [PageController::class, 'terms'])->name('page.terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('page.privacy');
Route::get('/contact', [PageController::class, 'contact'])->name('page.contact');


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
// Google OAuth
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

// Phone OTP
Route::get('/verify-phone', [PhoneController::class, 'showForm'])->middleware('auth');
Route::post('/verify-phone', [PhoneController::class, 'savePhone'])->middleware('auth');

// Login redirect
Route::get('/login', fn() => redirect()->route('google.login'))->name('login');

// Logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->middleware('auth')->name('user.logout');


/*
|--------------------------------------------------------------------------
| FRONTEND SUBSCRIPTION SYSTEM
|--------------------------------------------------------------------------
*/

// Show plans
Route::get('/plans', [SubscriptionController::class, 'index'])->name('plans.index');

// Purchase Page
Route::get('/plans/{plan}/purchase', [SubscriptionController::class, 'purchasePage'])
    ->name('plans.purchase')
    ->middleware('auth');

// Confirm Purchase
Route::post('/plans/{plan}/purchase-confirm', [SubscriptionController::class, 'purchaseConfirm'])
    ->name('plans.purchase.confirm')
    ->middleware('auth');

// My Plan
<<<<<<< HEAD
Route::get('/my-Plan', [SubscriptionController::class, 'myPlan'])
=======
Route::get('/my-plan', [SubscriptionController::class, 'myPlan'])
>>>>>>> 5f6b75d (update)
    ->name('user.myplan')
    ->middleware('auth');

// Simple Contact-Based Subscription
Route::middleware('auth')->group(function () {
<<<<<<< HEAD
    Route::get('/plans-Basic', [SubscriptionController::class, 'showForm'])->name('plans.basic');
    Route::post('/plans-Basic', [SubscriptionController::class, 'store'])->name('plans.basic.store');
=======
    Route::get('/plans-basic', [SubscriptionController::class, 'showForm'])->name('plans.basic');
    Route::post('/plans-basic', [SubscriptionController::class, 'store'])->name('plans.basic.store');
>>>>>>> 5f6b75d (update)
});


/*
|--------------------------------------------------------------------------
| SELLER + REPORT ROUTES
|--------------------------------------------------------------------------
*/

// Seller Collaboration
Route::get('/seller-collaboration', [SellerController::class, 'showForm'])->name('seller.form');
Route::post('/seller-collaboration', [SellerController::class, 'submitForm'])->name('seller.submit');

// Public Report Form
Route::get('/report-offer', [ReportController::class, 'form'])->name('report.form');
Route::post('/report-offer', [ReportController::class, 'submit'])->name('report.submit');

