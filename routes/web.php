<?php

use App\Http\Controllers\ApiDocumentationController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Seller\SellerDashboardController;
use Illuminate\Support\Facades\Route;

// All {id} parameters in this file are public UUIDs, never sequential numeric ids.
Route::pattern('id', '[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}');

/*
|--------------------------------------------------------------------------
| Web Routes — EcoTrace E-Waste Management & Traceability System
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. PUBLIC WEBSITE ROUTES
// ==========================================
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/services', [PublicController::class, 'services'])->name('services');
Route::get('/how-it-works', [PublicController::class, 'howItWorks'])->name('how-it-works');
Route::get('/blog', [PublicController::class, 'blogIndex'])->name('blog.index');
Route::get('/blog/{slug}', [PublicController::class, 'blogShow'])->name('blog.show');
Route::get('/gallery', [PublicController::class, 'gallery'])->name('gallery');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::get('/faq', [PublicController::class, 'faq'])->name('faq');
Route::get('/privacy', [PublicController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PublicController::class, 'terms'])->name('terms');
Route::get('/api-docs', [ApiDocumentationController::class, 'index'])->name('api.docs');
Route::get('/api-docs/openapi.json', [ApiDocumentationController::class, 'openapi'])->name('api.docs.openapi');
Route::get('/chatbot/history', [ChatbotController::class, 'history'])->name('chatbot.history');
Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])
    ->middleware('throttle:20,1')
    ->name('chatbot.ask');
Route::post('/chatbot/clear', [ChatbotController::class, 'clear'])
    ->middleware('throttle:10,1')
    ->name('chatbot.clear');

// ==========================================
// 2. AUTHENTICATION & PASSWORD ROUTES
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->middleware('throttle:5,1')->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/verify-email', [AuthController::class, 'showVerifyEmailNotice'])->name('verification.notice');
    Route::post('/email/verification-notification', [AuthController::class, 'resendVerificationEmail'])->middleware('throttle:3,1')->name('verification.send');
});

// ==========================================
// 3. CUSTOMER / E-WASTE GENERATOR PORTAL
// ==========================================
Route::prefix('customer')
    ->name('customer.')
    ->middleware(['auth', 'role:customer', 'no.cache'])
    ->group(function () {
        // Account home: /customer/ lands on the dashboard (shopping-site /account/ pattern)
        Route::get('/', fn () => redirect()->route('customer.dashboard'))->name('index');

        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

        // Pickup Requests
        Route::get('/requests', [CustomerDashboardController::class, 'requestsIndex'])->name('requests.index');
        Route::get('/requests/create', [CustomerDashboardController::class, 'requestsCreate'])->name('requests.create');
        Route::get('/requests/{id}', [CustomerDashboardController::class, 'requestsShow'])->name('requests.show');
        Route::get('/requests/{id}/track', [CustomerDashboardController::class, 'requestsTrack'])->name('requests.track');

        // History & Certificates
        Route::get('/history', [CustomerDashboardController::class, 'history'])->name('history');
        Route::get('/history/{id}/certificate', [CustomerDashboardController::class, 'certificate'])->name('history.certificate');

        // Notifications
        Route::get('/notifications', [CustomerDashboardController::class, 'notifications'])->name('notifications');

        // Profile & Settings
        Route::get('/profile', [CustomerDashboardController::class, 'profile'])->name('profile');
    });

// ==========================================
// 4. COLLECTION PARTNER / SELLER PORTAL
// ==========================================
Route::prefix('seller')
    ->name('seller.')
    ->middleware(['auth', 'role:seller', 'no.cache'])
    ->group(function () {
        Route::get('/', fn () => redirect()->route('seller.dashboard'))->name('index');
        Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');

        // Assigned Requests
        Route::get('/requests', [SellerDashboardController::class, 'requestsIndex'])->name('requests.index');
        Route::get('/requests/{id}', [SellerDashboardController::class, 'requestsShow'])->name('requests.show');

        // Operational Schedule & History
        Route::get('/schedule', [SellerDashboardController::class, 'schedule'])->name('schedule');
        Route::get('/history', [SellerDashboardController::class, 'history'])->name('history');

        // Compliance Documents
        Route::get('/documents', [SellerDashboardController::class, 'documents'])->name('documents');

        // Notifications
        Route::get('/notifications', [SellerDashboardController::class, 'notifications'])->name('notifications');

        // Profile & Settings
        Route::get('/profile', [SellerDashboardController::class, 'profile'])->name('profile');
    });

// ==========================================
// 5. ADMINISTRATIVE CONTROL PANEL
// ==========================================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin', 'no.cache'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Customers
        Route::get('/customers', [AdminDashboardController::class, 'customersIndex'])->name('customers.index');
        Route::get('/customers/{id}', [AdminDashboardController::class, 'customersShow'])->name('customers.show');

        // Collection Partners
        Route::get('/partners', [AdminDashboardController::class, 'partnersIndex'])->name('partners.index');
        Route::get('/partners/{id}', [AdminDashboardController::class, 'partnersShow'])->name('partners.show');

        // Partner Verification Queue
        Route::get('/verifications', [AdminDashboardController::class, 'verificationsIndex'])->name('verifications.index');
        Route::post('/verifications/{id}/verify', [AdminDashboardController::class, 'verificationsVerify'])->name('verifications.verify');
        Route::post('/verifications/{id}/reject', [AdminDashboardController::class, 'verificationsReject'])->name('verifications.reject');
        Route::get('/documents/{id}/download', [AdminDashboardController::class, 'documentsDownload'])->name('documents.download');

        // E-Waste Requests & Dispatch
        Route::get('/requests', [AdminDashboardController::class, 'requestsIndex'])->name('requests.index');
        Route::get('/requests/{id}', [AdminDashboardController::class, 'requestsShow'])->name('requests.show');
        Route::post('/requests/{id}/approve', [AdminDashboardController::class, 'requestsApprove'])->name('requests.approve');
        Route::post('/requests/{id}/reject', [AdminDashboardController::class, 'requestsReject'])->name('requests.reject');
        Route::post('/requests/{id}/assign', [AdminDashboardController::class, 'requestsAssign'])->name('requests.assign');

        // Assignments
        Route::get('/assignments', [AdminDashboardController::class, 'assignmentsIndex'])->name('assignments.index');

        // Tracking & Chain-of-Custody
        Route::get('/tracking', [AdminDashboardController::class, 'trackingIndex'])->name('tracking.index');

        // Recycling Outcomes
        Route::get('/outcomes', [AdminDashboardController::class, 'outcomesIndex'])->name('outcomes.index');
        Route::post('/outcomes', [AdminDashboardController::class, 'outcomesStore'])->name('outcomes.store');

        // Chatbot Leads
        Route::get('/leads', [AdminDashboardController::class, 'leadsIndex'])->name('leads.index');
        Route::post('/leads/{id}/status', [AdminDashboardController::class, 'leadsUpdateStatus'])->name('leads.status');

        // Gallery Manager
        Route::get('/gallery', [AdminGalleryController::class, 'index'])->name('gallery.index');
        Route::get('/gallery/create', [AdminGalleryController::class, 'create'])->name('gallery.create');
        Route::post('/gallery', [AdminGalleryController::class, 'store'])->name('gallery.store');
        Route::get('/gallery/{galleryImage}/edit', [AdminGalleryController::class, 'edit'])->name('gallery.edit');
        Route::put('/gallery/{galleryImage}', [AdminGalleryController::class, 'update'])->name('gallery.update');
        Route::delete('/gallery/{galleryImage}', [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');

        // Blog Article Manager
        Route::get('/blog', [AdminBlogController::class, 'index'])->name('blog.index');
        Route::get('/blog/create', [AdminBlogController::class, 'create'])->name('blog.create');
        Route::post('/blog', [AdminBlogController::class, 'store'])->name('blog.store');
        Route::get('/blog/{blogArticle}/edit', [AdminBlogController::class, 'edit'])->name('blog.edit');
        Route::put('/blog/{blogArticle}', [AdminBlogController::class, 'update'])->name('blog.update');
        Route::delete('/blog/{blogArticle}', [AdminBlogController::class, 'destroy'])->name('blog.destroy');

        // Reports & Analytics
        Route::get('/reports', [AdminDashboardController::class, 'reportsIndex'])->name('reports.index');
        Route::get('/reports/export-csv', [AdminDashboardController::class, 'reportsExportCsv'])->name('reports.export-csv');

        // System Notifications
        Route::get('/notifications', [AdminDashboardController::class, 'notificationsIndex'])->name('notifications.index');

        // System Settings
        Route::get('/settings', [AdminDashboardController::class, 'settingsIndex'])->name('settings.index');

        // Admin Profile
        Route::get('/profile', [AdminDashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [AdminDashboardController::class, 'profileUpdate'])->name('profile.update');
    });
