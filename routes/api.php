<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CategoryController;

Route::post('/auth/login', [AuthController::class, 'login']);
Route::group(["middleware" => 'auth:api'], function(){

    // Categories
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::get('/categories/{id}', [CategoryController::class, 'show']);
    Route::post('/categories', [CategoryController::class, 'update']);
    Route::delete('/categories', [CategoryController::class, 'delete']);

    //product
    Route::get('/products',[ProductController::class, 'index']);
    Route::get('/products/{id}/show',[ProductController::class, 'show']);
    Route::post('products/store', [ProductController::class, 'store']);
    Route::post('product/{id}/update',[ProductController::class, 'update']);
    Route::post('product/{id}/delete',[ProductController::class, 'delete']);

});


