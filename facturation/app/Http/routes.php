<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/

Route::group(['middleware' => ['web']], function () {
    Route::get('/', [
        'as' => 'factures.index',
        'uses' => 'FacturePageController@index',
    ]);

    Route::get('factures', [
        'as' => 'factures.list',
        'uses' => 'FacturePageController@index',
    ]);

    Route::get('home', 'HomeController@index');

    Route::auth();
});

Route::group([
    'prefix' => 'api',
    'middleware' => ['api', 'auth.basic'],
], function () {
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
