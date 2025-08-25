<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MovieController;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('orders', OrderController::class);
Route::resource('customers', CustomerController::class);
Route::resource('movies', MovieController::class);
