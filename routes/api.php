<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\CustomerApiController;
use App\Http\Controllers\Api\PublicApiController;
use App\Http\Controllers\Api\SellerApiController;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - EcoTrace REST API v1
|--------------------------------------------------------------------------
| Public endpoints are stateless. Authenticated endpoints accept a Bearer
| token (external clients) or the same-origin web session (Blade + JS fetch).
| Session-authenticated mutations additionally require a CSRF token.
*/

Route::get('/health', [PublicApiController::class, 'health'])->name('api.health');

Route::prefix('v1')->group(function () {
    // ---------------- Public ----------------
    Route::middleware('throttle:60,1')->group(function () {
        Route::get('/categories', [PublicApiController::class, 'categories'])->name('api.v1.categories');
        Route::get('/tracking/{reference_no}', [PublicApiController::class, 'tracking'])
            ->middleware('throttle:api-tracking')
            ->name('api.v1.tracking');

        Route::prefix('public')->name('api.v1.public.')->group(function () {
            Route::get('/home', [PublicApiController::class, 'home'])->name('home');
            Route::get('/about', [PublicApiController::class, 'about'])->name('about');
            Route::get('/services', [PublicApiController::class, 'services'])->name('services');
            Route::get('/how-it-works', [PublicApiController::class, 'howItWorks'])->name('how-it-works');
            Route::get('/faqs', [PublicApiController::class, 'faqs'])->name('faqs');
            Route::get('/gallery', [PublicApiController::class, 'gallery'])->name('gallery');
            Route::get('/blog', [PublicApiController::class, 'blogIndex'])->name('blog.index');
            Route::get('/blog/{slug}', [PublicApiController::class, 'blogShow'])->name('blog.show');
            Route::get('/contact', [PublicApiController::class, 'contact'])->name('contact');
            Route::post('/contact', [PublicApiController::class, 'contactSubmit'])
                ->middleware('throttle:api-write')
                ->name('contact.submit');
        });
    });

    Route::post('/auth/login', [AuthApiController::class, 'login'])
        ->middleware(['throttle:60,1', 'throttle:api-login'])
        ->name('api.v1.login');

    // ---------------- Authenticated ----------------
    Route::middleware([
        EncryptCookies::class,
        AddQueuedCookiesToResponse::class,
        StartSession::class,
        'throttle:60,1',
        'auth.api_token',
        'api.csrf',
    ])->group(function () {
        Route::get('/auth/me', [AuthApiController::class, 'me'])->name('api.v1.me');
        Route::post('/auth/logout', [AuthApiController::class, 'logout'])->name('api.v1.logout');

        // Customer portal
        Route::prefix('customer')->name('api.v1.customer.')
            ->middleware('api.role:customer')
            ->group(function () {
                Route::get('/dashboard', [CustomerApiController::class, 'dashboard'])->name('dashboard');
                Route::get('/requests', [CustomerApiController::class, 'requestsIndex'])->name('requests.index');
                Route::post('/requests', [CustomerApiController::class, 'requestsStore'])
                    ->middleware('throttle:api-write')->name('requests.store');
                Route::get('/requests/{uuid}', [CustomerApiController::class, 'requestsShow'])->name('requests.show');
                Route::get('/requests/{uuid}/track', [CustomerApiController::class, 'requestsTrack'])->name('requests.track');
                Route::post('/requests/{uuid}/cancel', [CustomerApiController::class, 'requestsCancel'])
                    ->middleware('throttle:api-write')->name('requests.cancel');
                Route::get('/history', [CustomerApiController::class, 'history'])->name('history');
                Route::get('/certificates/{uuid}', [CustomerApiController::class, 'certificate'])->name('certificates.show');
                Route::get('/notifications', [CustomerApiController::class, 'notifications'])->name('notifications.index');
                Route::post('/notifications/{id}/read', [CustomerApiController::class, 'markNotificationRead'])
                    ->middleware('throttle:api-write')->name('notifications.read');
                Route::get('/profile', [CustomerApiController::class, 'profile'])->name('profile.show');
                Route::put('/profile', [CustomerApiController::class, 'profileUpdate'])
                    ->middleware('throttle:api-write')->name('profile.update');
                Route::put('/password', [CustomerApiController::class, 'passwordUpdate'])
                    ->middleware('throttle:api-write')->name('password.update');
            });

        // Seller / collection partner portal
        Route::prefix('seller')->name('api.v1.seller.')
            ->middleware('api.role:seller')
            ->group(function () {
                Route::get('/dashboard', [SellerApiController::class, 'dashboard'])->name('dashboard');
                Route::get('/assignments', [SellerApiController::class, 'assignmentsIndex'])->name('assignments.index');
                Route::get('/assignments/{uuid}', [SellerApiController::class, 'assignmentsShow'])->name('assignments.show');
                Route::patch('/assignments/{uuid}/status', [SellerApiController::class, 'updateStatus'])
                    ->middleware('throttle:api-write')->name('assignments.status');
                Route::get('/schedule', [SellerApiController::class, 'schedule'])->name('schedule');
                Route::get('/history', [SellerApiController::class, 'history'])->name('history');
                Route::get('/documents', [SellerApiController::class, 'documents'])->name('documents.index');
                Route::post('/documents', [SellerApiController::class, 'documentsStore'])
                    ->middleware('throttle:api-write')->name('documents.store');
                Route::get('/documents/{uuid}/view', [SellerApiController::class, 'documentsView'])->name('documents.view');
                Route::get('/documents/{uuid}/download', [SellerApiController::class, 'documentsDownload'])->name('documents.download');
                Route::put('/documents/{uuid}', [SellerApiController::class, 'documentsUpdate'])
                    ->middleware('throttle:api-write')->name('documents.update');
                Route::delete('/documents/{uuid}', [SellerApiController::class, 'documentsDestroy'])
                    ->middleware('throttle:api-write')->name('documents.destroy');
                Route::get('/notifications', [SellerApiController::class, 'notifications'])->name('notifications.index');
                Route::post('/notifications/{id}/read', [SellerApiController::class, 'markNotificationRead'])
                    ->middleware('throttle:api-write')->name('notifications.read');
                Route::get('/profile', [SellerApiController::class, 'profile'])->name('profile.show');
                Route::put('/profile', [SellerApiController::class, 'profileUpdate'])
                    ->middleware('throttle:api-write')->name('profile.update');
            });

        // Backward-compatible pickup request endpoints (customer/admin).
        Route::middleware('api.role:customer,admin')->group(function () {
            Route::get('/requests', [CustomerApiController::class, 'requestsIndex'])->name('api.v1.requests.index');
            Route::post('/requests', [CustomerApiController::class, 'requestsStore'])
                ->middleware('throttle:api-write')->name('api.v1.requests.store');
            Route::get('/requests/{uuid}', [CustomerApiController::class, 'requestsShow'])->name('api.v1.requests.show');
            Route::post('/requests/{uuid}/cancel', [CustomerApiController::class, 'requestsCancel'])
                ->middleware('throttle:api-write')->name('api.v1.requests.cancel');
        });
    });
});
