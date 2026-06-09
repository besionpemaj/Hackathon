<?php

use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DemoUserController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SegmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('offers', OfferController::class)->except(['show']);

    Route::get('segments', [SegmentController::class, 'index'])->name('segments.index');
    Route::post('segments/formula', [SegmentController::class, 'storeFormula'])->name('segments.formula.store');
    Route::delete('segments/formula/{formula}', [SegmentController::class, 'destroyFormula'])->name('segments.formula.destroy');
    Route::patch('segments/{segment}/account-discount', [SegmentController::class, 'updateAccountDiscount'])->name('segments.account.update');

    Route::resource('users', DemoUserController::class)->except(['show']);

    Route::resource('banners', BannerController::class)->except(['show']);
});
