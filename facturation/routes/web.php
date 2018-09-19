<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [
    'as' => 'factures.index',
    'uses' => 'FacturePageController@index',
]);

Route::get('factures', [
    'as' => 'factures.list',
    'uses' => 'FacturePageController@index',
]);

Auth::routes(['verify' => true]);

Route::get('/home', 'HomeController@index')->name('home');
