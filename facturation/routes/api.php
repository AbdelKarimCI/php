<?php

use App\Enums\FactureStatus;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\DetailFactureController;
use App\Http\Controllers\Api\FactureController;
use App\Http\Controllers\Api\ProduitController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
})->name('api.user');

Route::middleware('auth.basic')->name('api.')->group(function () {
    Route::apiResource('clients', ClientController::class);
    Route::apiResource('produits', ProduitController::class);
    Route::apiResource('factures', FactureController::class);
    Route::apiResource('factures.details', DetailFactureController::class)->scoped([
        'facture' => 'numero',
        'detail' => 'produit_reference',
    ]);

    Route::get('factures-status/options', function () {
        return collect(FactureStatus::cases())->map(fn (FactureStatus $status) => [
            'value' => $status->value,
            'label' => $status->label(),
        ]);
    })->name('factures.status-options');
});
