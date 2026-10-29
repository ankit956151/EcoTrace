<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - EcoTrace REST API
|--------------------------------------------------------------------------
*/

Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'application' => 'EcoTrace E-Waste Management System',
        'timestamp' => now()->toIso8601String(),
    ]);
});
