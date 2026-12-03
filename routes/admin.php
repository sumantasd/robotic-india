<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmailSettingsController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])
            ->middleware('permission:dashboard.view')
            ->name('dashboard');

        Route::middleware('permission:products.manage')->group(function (): void {
            Route::resource('products', ProductController::class);
        });

        Route::middleware('permission:categories.manage')->group(function (): void {
            Route::resource('categories', CategoryController::class)->except(['show']);
        });

        Route::middleware('permission:enquiries.manage')->prefix('enquiries')->name('enquiries.')->group(function (): void {
            Route::get('/', [EnquiryController::class, 'index'])->name('index');
            Route::get('/export', [EnquiryController::class, 'exportCsv'])->name('export');
            Route::get('/{enquiry}', [EnquiryController::class, 'show'])->name('show');
            Route::put('/{enquiry}', [EnquiryController::class, 'update'])->name('update');
            Route::post('/{enquiry}/notes', [EnquiryController::class, 'addNote'])->name('notes.store');
        });

        Route::middleware('permission:homepage.manage')->prefix('cms')->name('cms.')->group(function (): void {
            Route::get('/', [CmsController::class, 'index'])->name('index');
            Route::put('/slides/{slide}', [CmsController::class, 'updateSlide'])->name('slides.update');
            Route::put('/settings', [CmsController::class, 'updateSettings'])->name('settings.update');
        });

        Route::middleware('permission:media.manage')->prefix('media')->name('media.')->group(function (): void {
            Route::get('/', [MediaController::class, 'index'])->name('index');
            Route::post('/', [MediaController::class, 'store'])->name('store');
            Route::delete('/{media}', [MediaController::class, 'destroy'])->name('destroy');
        });

        Route::middleware('permission:testimonials.manage')->group(function (): void {
            Route::resource('testimonials', TestimonialController::class)->except(['show']);
        });

        Route::middleware('permission:enquiries.manage')->prefix('newsletter')->name('newsletter.')->group(function (): void {
            Route::get('/', [NewsletterController::class, 'index'])->name('index');
            Route::get('/export', [NewsletterController::class, 'exportCsv'])->name('export');
            Route::patch('/{subscriber}/toggle', [NewsletterController::class, 'toggleStatus'])->name('toggle');
        });

        Route::middleware('permission:users.manage')->group(function (): void {
            Route::resource('users', UserController::class)->except(['show', 'destroy']);
        });

        Route::get('/activity-logs', [ActivityLogController::class, 'index'])
            ->middleware('permission:activity_logs.view')
            ->name('activity-logs.index');

        Route::middleware('permission:seo.manage')->prefix('seo')->name('seo.')->group(function (): void {
            Route::get('/', [SeoController::class, 'index'])->name('index');
            Route::put('/global', [SeoController::class, 'updateGlobal'])->name('global.update');
            Route::put('/pages/{seoPage}', [SeoController::class, 'updatePage'])->name('pages.update');
        });

        Route::middleware('permission:settings.manage')->prefix('email-settings')->name('email-settings.')->group(function (): void {
            Route::get('/', [EmailSettingsController::class, 'index'])->name('index');
            Route::put('/', [EmailSettingsController::class, 'update'])->name('update');
            Route::post('/test', [EmailSettingsController::class, 'sendTest'])->name('test');
        });
    });
});
