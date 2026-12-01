<?php

use Illuminate\Support\Facades\Route;

/*
Route::get('/', function () {
    return view('welcome');
});
*/

// home
Route::get('/','App\Http\Controllers\HomeController@index')->name('home.index');
Route::get('/about','App\Http\Controllers\HomeController@about')->name('home.about');

// products
Route::get('/products','App\Http\Controllers\ProductController@index')
    ->name('product.index');
Route::get('/products/{id}','App\Http\Controllers\ProductController@show')
    ->name('product.show');