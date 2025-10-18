<?php

use App\Http\Controllers\Web\Backend\CMS\Home\BannerController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Frontend\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

Route::prefix('/cms')->name('admin.cms.')->group(function () {
    Route::controller(BannerController::class)->group(callback: function () {
        Route::get("/banner", 'index')->name('banner.index');
        Route::post("/banner/update",'update')->name('banner.update');
    });
});
