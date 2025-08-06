<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::controller(ProductController::class)->group(function(){
    Route::get('/','index')->name('product.index');
    Route::post('/add-product','store')->name('store.product');
    Route::get('/get-products','get')->name('get.products');
    Route::post('/edit-product','edit')->name('edit.product');
});