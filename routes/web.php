<?php

use App\Http\Controllers\ClassificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('classifications', ClassificationController::class)->except(['show']);
Route::get('/classifications/export', [ClassificationController::class, 'export'])
    ->name('classifications.export');
Route::post('/classifications/import', [ClassificationController::class, 'import'])
    ->name('classifications.import');
