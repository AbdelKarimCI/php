<?php

use App\Http\Controllers\Billing\ClientController as BillingClientController;
use App\Http\Controllers\Billing\FactureController as BillingFactureController;
use App\Http\Controllers\Billing\ProduitController as BillingProduitController;
use App\Http\Controllers\FacturePageController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [FacturePageController::class, 'index'])->name('front.factures.index');

Auth::routes(['verify' => true]);

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('clients', BillingClientController::class)->except('show');
    Route::resource('produits', BillingProduitController::class)->except('show');
    Route::resource('factures', BillingFactureController::class);

    Route::view('desktop', 'desktop.index')->name('desktop');

    Route::prefix('desktop/api')->name('desktop.api.')->group(function () {
        Route::apiResource('clients', \App\Http\Controllers\Desktop\Api\ClientController::class);
        Route::apiResource('produits', \App\Http\Controllers\Desktop\Api\ProduitController::class);
        Route::apiResource('factures', \App\Http\Controllers\Desktop\Api\FactureController::class);
        Route::apiResource('factures.details', \App\Http\Controllers\Desktop\Api\DetailFactureController::class)->scoped([
            'facture' => 'numero',
            'detail' => 'produit_reference',
        ]);
    });
});
