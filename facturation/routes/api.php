<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
})->name('api.user');

Route::middleware('auth.basic')->group(function () {
    Route::get('clients', 'Api\ClientController@index');
    Route::get('clients/{identifiant}', 'Api\ClientController@show');
    Route::post('clients', 'Api\ClientController@store');
    Route::put('clients/{identifiant}', 'Api\ClientController@update');
    Route::delete('clients/{identifiant}', 'Api\ClientController@destroy');

    Route::get('produits', 'Api\ProduitController@index');
    Route::get('produits/{reference}', 'Api\ProduitController@show');
    Route::post('produits', 'Api\ProduitController@store');
    Route::put('produits/{reference}', 'Api\ProduitController@update');
    Route::delete('produits/{reference}', 'Api\ProduitController@destroy');

    Route::get('factures', 'Api\FactureController@index');
    Route::get('factures/{numero}', 'Api\FactureController@show');
    Route::post('factures', 'Api\FactureController@store');
    Route::put('factures/{numero}', 'Api\FactureController@update');
    Route::delete('factures/{numero}', 'Api\FactureController@destroy');

    Route::get('factures/{numero}/details', 'Api\DetailFactureController@index');
    Route::get('factures/{numero}/details/{reference}', 'Api\DetailFactureController@show');
    Route::post('factures/{numero}/details', 'Api\DetailFactureController@store');
    Route::put('factures/{numero}/details/{reference}', 'Api\DetailFactureController@update');
    Route::delete('factures/{numero}/details/{reference}', 'Api\DetailFactureController@destroy');
});
