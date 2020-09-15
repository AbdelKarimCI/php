<?php

use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\DetailFactureController;
use App\Http\Controllers\Api\FactureController;
use App\Http\Controllers\Api\ProduitController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
})->name('api.user');

Route::middleware('auth.basic')->group(function () {
    Route::get('clients', [ClientController::class, 'index']);
    Route::get('clients/{identifiant}', [ClientController::class, 'show']);
    Route::post('clients', [ClientController::class, 'store']);
    Route::put('clients/{identifiant}', [ClientController::class, 'update']);
    Route::delete('clients/{identifiant}', [ClientController::class, 'destroy']);

    Route::get('produits', [ProduitController::class, 'index']);
    Route::get('produits/{reference}', [ProduitController::class, 'show']);
    Route::post('produits', [ProduitController::class, 'store']);
    Route::put('produits/{reference}', [ProduitController::class, 'update']);
    Route::delete('produits/{reference}', [ProduitController::class, 'destroy']);

    Route::get('factures', [FactureController::class, 'index']);
    Route::get('factures/{numero}', [FactureController::class, 'show']);
    Route::post('factures', [FactureController::class, 'store']);
    Route::put('factures/{numero}', [FactureController::class, 'update']);
    Route::delete('factures/{numero}', [FactureController::class, 'destroy']);

    Route::get('factures/{numero}/details', [DetailFactureController::class, 'index']);
    Route::get('factures/{numero}/details/{reference}', [DetailFactureController::class, 'show']);
    Route::post('factures/{numero}/details', [DetailFactureController::class, 'store']);
    Route::put('factures/{numero}/details/{reference}', [DetailFactureController::class, 'update']);
    Route::delete('factures/{numero}/details/{reference}', [DetailFactureController::class, 'destroy']);
});
