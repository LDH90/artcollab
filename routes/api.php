<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProfileValidationController;
use App\Http\Controllers\BadgeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/profile-validations', [ProfileValidationController::class, 'store']);
Route::get('/profile-validations', [ProfileValidationController::class, 'index']);
Route::get('/badges/unverified-counts', [BadgeController::class, 'getUnverifiedCounts'])->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard/verification-per-resource', [\App\Http\Controllers\DashboardController::class, 'getPerResourceVerificationCounts']);
    Route::get('/dashboard/monthly-growth', [\App\Http\Controllers\DashboardController::class, 'getMonthlyGrowth']);
});
