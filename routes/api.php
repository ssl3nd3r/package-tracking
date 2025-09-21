<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ModelController;
use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\RecipientController;
use App\Http\Controllers\Api\EventController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Models API Routes
Route::prefix('models')->group(function () {
    Route::apiResource('/', ModelController::class)->parameters(['' => 'model']);
    Route::get('active', [ModelController::class, 'active']);
    Route::get('{id}/stats', [ModelController::class, 'stats']);
});

// Packages API Routes
Route::prefix('packages')->group(function () {
    Route::apiResource('/', PackageController::class)->parameters(['' => 'package']);
    Route::get('{id}/version/{version}', [PackageController::class, 'version']);
    Route::post('{id}/send', [PackageController::class, 'send']);
    Route::post('{id}/models', [PackageController::class, 'addModels']);
    Route::delete('{id}/models', [PackageController::class, 'removeModels']);
    Route::get('{id}/stats', [PackageController::class, 'stats']);
});

// Recipients API Routes
Route::prefix('recipients')->group(function () {
    Route::apiResource('/', RecipientController::class)->parameters(['' => 'recipient']);
    Route::post('{id}/view-package', [RecipientController::class, 'viewPackage']);
    Route::post('{id}/view-model/{modelId}', [RecipientController::class, 'viewModel']);
    Route::post('{id}/shortlist/{modelId}', [RecipientController::class, 'shortlistModel']);
    Route::delete('{id}/shortlist/{modelId}', [RecipientController::class, 'unshortlistModel']);
    Route::post('{id}/download/{modelId}', [RecipientController::class, 'downloadModel']);
    Route::post('{id}/comment', [RecipientController::class, 'addComment']);
    Route::get('{id}/activity', [RecipientController::class, 'activity']);
    Route::get('{id}/stats', [RecipientController::class, 'stats']);
});

// Events API Routes
Route::prefix('events')->group(function () {
    Route::get('/', [EventController::class, 'index']);
    Route::get('recipient/{recipientId}', [EventController::class, 'byRecipient']);
    Route::get('package/{packageId}', [EventController::class, 'byPackage']);
    Route::get('model/{modelId}', [EventController::class, 'byModel']);
    Route::get('type/{eventType}', [EventController::class, 'byType']);
    Route::get('date-range', [EventController::class, 'byDateRange']);
    Route::get('stats', [EventController::class, 'stats']);
    Route::get('top-models', [EventController::class, 'topModels']);
    Route::get('recipient/{recipientId}/engagement', [EventController::class, 'recipientEngagement']);
    Route::get('package/{packageId}/performance', [EventController::class, 'packagePerformance']);
    Route::post('cleanup', [EventController::class, 'cleanup']);
});
