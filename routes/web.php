<?php

use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\EnquiryController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\ProductController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function (): void {
    Route::get('/', 'home')->name('home');
    Route::get('/about-us', 'about')->name('about');
    Route::get('/home-appliances', 'homeAppliances')->name('home-appliances');
    Route::get('/technology', 'technology')->name('technology');
    Route::get('/why-robotic', 'whyRobotic')->name('why-robotic');
    Route::get('/warranty-and-service', 'warrantyService')->name('warranty-service');
    Route::get('/dealer-enquiry', 'dealerEnquiry')->name('dealer-enquiry');
    Route::get('/customer-stories', 'customerStories')->name('customer-stories');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/contact-us', 'contact')->name('contact');
    Route::get('/iso-certification', 'isoCertification')->name('iso-certification');
    Route::get('/privacy-policy', 'privacyPolicy')->name('privacy-policy');
    Route::get('/terms-and-conditions', 'termsConditions')->name('terms-conditions');
    Route::get('/returns-policy', 'returnsPolicy')->name('returns-policy');
    Route::get('/ro-water-purifier', 'roWaterPurifier')->name('categories.ro-water-purifier');
    Route::get('/cook-top', 'cookTop')->name('categories.cook-top');
    Route::get('/sitemap.xml', 'sitemap')->name('sitemap');
    Route::get('/robots.txt', 'robots')->name('robots');
});

Route::controller(ProductController::class)->prefix('products')->name('products.')->group(function (): void {
    Route::get('/', 'index')->name('index');
    Route::get('/category/{slug}', 'category')->name('category');
    Route::get('/{slug}', 'show')->name('show');
});

Route::controller(BlogController::class)->prefix('journal')->name('blog.')->group(function (): void {
    Route::get('/', 'index')->name('index');
    Route::get('/{slug}', 'show')->name('show');
});

Route::controller(EnquiryController::class)->middleware('throttle:10,1')->group(function (): void {
    Route::post('/contact-us/submit', 'submitContact')->name('forms.contact');
    Route::post('/dealer-enquiry/submit', 'submitDealer')->name('forms.dealer');
    Route::post('/newsletter/subscribe', 'submitNewsletter')->name('forms.newsletter');
});

require __DIR__.'/admin.php';
