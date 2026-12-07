<?php

use App\Http\Controllers\Api\ClassificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('classifications', ClassificationController::class)
    ->names('api.classifications');
