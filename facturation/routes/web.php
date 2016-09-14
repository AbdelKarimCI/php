<?php

Route::get('/', [
    'as' => 'factures.index',
    'uses' => 'FacturePageController@index',
]);

Route::get('factures', [
    'as' => 'factures.list',
    'uses' => 'FacturePageController@index',
]);

Auth::routes();

Route::get('/home', 'HomeController@index');
