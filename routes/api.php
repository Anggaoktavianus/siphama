<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DropdownController;
use App\Http\Controllers\Api\PestAttackController;
use App\Http\Controllers\Api\PestControlController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Master Data Dropdowns
    Route::get('/dropdowns/planting-areas', [DropdownController::class, 'plantingAreas']);
    Route::get('/dropdowns/regencies', [DropdownController::class, 'regencies']);
    Route::get('/dropdowns/districts/{regencyId}', [DropdownController::class, 'districts']);
    Route::get('/dropdowns/villages/{districtId}', [DropdownController::class, 'villages']);
    
    Route::get('/dropdowns/pest-types', [DropdownController::class, 'pestTypes']);
    Route::get('/dropdowns/observation-periods', [DropdownController::class, 'observationPeriods']);
    Route::get('/dropdowns/varieties/{commodityId?}', [DropdownController::class, 'varieties']);
    Route::get('/dropdowns/commodities', [DropdownController::class, 'commodities']);

    // Pest Attacks
    Route::apiResource('attacks', PestAttackController::class, ['as' => 'api']);

    // Pest Controls
    Route::apiResource('controls', PestControlController::class, ['as' => 'api']);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
