<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Siphama\PestAttackController;

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
});

Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth'])->group(function () {
    // Redirect / to /siphama/dashboard
    Route::get('/', function () {
        return redirect()->route('siphama.dashboard');
    });

    Route::prefix('siphama')->group(function () {
        // Dashboard
        Route::get('/dashboard', [App\Http\Controllers\Siphama\DashboardController::class, 'index'])->name('siphama.dashboard');
        
        // Master Data
        Route::resource('commodities', App\Http\Controllers\Siphama\CommodityController::class);
        Route::resource('observation-periods', App\Http\Controllers\Siphama\ObservationPeriodController::class);
        Route::resource('pesticides', App\Http\Controllers\Siphama\PesticideController::class);
        Route::resource('varieties', App\Http\Controllers\Siphama\VarietyController::class);
        Route::resource('pest-types', App\Http\Controllers\Siphama\PestTypeController::class);
        Route::resource('planting-areas', App\Http\Controllers\Siphama\PlantingAreaController::class)->names('siphama.planting-areas');
        Route::resource('users', App\Http\Controllers\Siphama\UserController::class);
        Route::resource('planting-area', App\Http\Controllers\Siphama\PlantingAreaController::class);

        // Ajax Routes
        Route::get('/ajax/regencies/{province}', [App\Http\Controllers\Siphama\UserController::class, 'getRegencies'])->name('ajax.regencies');
        Route::get('/ajax/districts/{regency}', [App\Http\Controllers\Siphama\UserController::class, 'getDistricts'])->name('ajax.districts');
        Route::get('/ajax/villages/{district}', [App\Http\Controllers\Siphama\UserController::class, 'getVillages'])->name('ajax.villages');
        
        // Core Features (Placeholders for now)
        Route::get('attacks/{id}/approve', [App\Http\Controllers\Siphama\PestAttackController::class, 'approve'])->name('attacks.approve');
        Route::post('attacks/{id}/reject', [App\Http\Controllers\Siphama\PestAttackController::class, 'reject'])->name('attacks.reject');
        Route::resource('attacks', App\Http\Controllers\Siphama\PestAttackController::class);

        Route::get('controls/{id}/approve', [App\Http\Controllers\Siphama\PestControlController::class, 'approve'])->name('controls.approve');
        Route::post('controls/{id}/reject', [App\Http\Controllers\Siphama\PestControlController::class, 'reject'])->name('controls.reject');
        Route::resource('controls', App\Http\Controllers\Siphama\PestControlController::class);

        Route::resource('reports', App\Http\Controllers\Siphama\ReportController::class);

        // API Helper Routes (Internal)
    
        Route::get('/api/districts/{regencyId}', [App\Http\Controllers\Siphama\PestAttackController::class, 'getDistricts'])->name('api.districts');
        Route::get('/api/villages/{districtId}', [App\Http\Controllers\Siphama\PestAttackController::class, 'getVillages'])->name('api.villages');
        Route::get('/api/varieties/{commodityId}', [App\Http\Controllers\Siphama\PestAttackController::class, 'getVarieties'])->name('api.varieties');
        Route::get('/api/planting-areas', [App\Http\Controllers\Siphama\PestAttackController::class, 'getPlantingAreas'])->name('api.planting-areas');
        Route::get('/api/search-pest-types', [App\Http\Controllers\Siphama\PestAttackController::class, 'searchPestTypes'])->name('api.search-pest-types');
        
        // Control API
        Route::get('/api/search-attacks', [App\Http\Controllers\Siphama\PestControlController::class, 'searchAttacks'])->name('api.search-attacks');
        Route::get('/api/search-pesticides', [App\Http\Controllers\Siphama\PestControlController::class, 'searchPesticides'])->name('api.search-pesticides');
        
        // Reports
        Route::get('/reports', [App\Http\Controllers\Siphama\ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/generate', [App\Http\Controllers\Siphama\ReportController::class, 'generate'])->name('reports.generate');
        Route::post('/reports/excel', [App\Http\Controllers\Siphama\ReportController::class, 'generateExcel'])->name('reports.excel');


        Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->middleware('auth')->name('siphama.logout');
    });
});