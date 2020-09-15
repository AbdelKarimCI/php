<?php

use App\Http\Controllers\FacturePageController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [FacturePageController::class, 'index'])->name('factures.index');

Route::get('factures', [FacturePageController::class, 'index'])->name('factures.list');

Auth::routes(['verify' => true]);

Route::get('/home', [HomeController::class, 'index'])->name('home');
