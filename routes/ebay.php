<?php

use Illuminate\Support\Facades\Route;
use SandyLake\EbayIntegration\Http\Controllers\EbayAuthController;

/*
|--------------------------------------------------------------------------
| eBay Integration Routes
|--------------------------------------------------------------------------
|
| Here you can register routes for the eBay integration package.
| These routes are loaded by the EbayIntegrationServiceProvider.
|
*/

Route::group(['prefix' => 'ebay', 'middleware' => ['web']], function () {
    Route::get('auth/redirect', [EbayAuthController::class, 'redirect'])->name('ebay.auth.redirect');
    Route::get('auth/callback', [EbayAuthController::class, 'callback'])->name('ebay.auth.callback');
    Route::get('auth/status', [EbayAuthController::class, 'status'])->name('ebay.auth.status');
});
