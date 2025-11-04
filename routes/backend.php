<?php

use App\Http\Controllers\Web\Backend\CMS\CreateAccountController;
use App\Http\Controllers\Web\Backend\CMS\Home\BannerController;
use App\Http\Controllers\Web\Backend\CMS\HomeHowWorkController;
use App\Http\Controllers\Web\Backend\CMS\PricingController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\PlanController;
use App\Http\Controllers\Web\Backend\Testimonial\TestimonialController;
use App\Http\Controllers\Web\Frontend\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

Route::prefix('/cms')->name('admin.cms.')->group(function () {
    Route::controller(BannerController::class)->group(callback: function () {
        Route::get("/banner", 'index')->name('banner.index');
        Route::post("/banner/update",'update')->name('banner.update');
    });

    Route::controller(HomeHowWorkController::class)->group(function () {
        Route::get('/home-how-work', 'index')->name('home-how-work.index');
        Route::get('/home-how-work/create', 'create')->name('home-how-work.create');
        Route::get('/home-how-work/{id}/edit', 'edit')->name('home-how-work.edit');
        Route::post('/home-how-work/{id}/update', 'update')->name('home-how-work.updates');
        Route::post('/home-how-work-update', 'homeHowWorkUpdate')->name('home-how-work.update');
        Route::post('/home-how-work/store', 'store')->name('home-how-work.store');
        Route::delete('/home-how-work/{id}/delete', 'destroy')->name('home-how-work.destroy');
    });

    Route::controller(PricingController::class)->group(function () {
        Route::get('/pricing', 'index')->name('pricing.index');
        Route::post('/pricing/update', 'update')->name('pricing.update');
    });
    Route::controller(CreateAccountController::class)->group(function () {
        Route::get('/account', 'index')->name('account.index');
        Route::post('/account/update', 'update')->name('account.update');
    });

});
Route::resource('/testimonial',TestimonialController::class)->names('admin.testimonial');


Route::resource('/plan',PlanController::class)->names('admin.plan');