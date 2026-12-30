<?php

use App\Http\Controllers\Api\V1\GiftController;
use App\Http\Controllers\Api\V1\MatchScopeController;
use App\Http\Controllers\Api\V1\PayChanguWebhookController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\SignalingInternalController;
use Illuminate\Support\Facades\Route;

Route::get('/scopes', MatchScopeController::class);
Route::post('/webhooks/paychangu', PayChanguWebhookController::class);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/payments/paychangu/initialize', [PaymentController::class, 'initializePayChangu']);
    Route::post('/gifts/send', [GiftController::class, 'send']);
});

use App\Http\Middleware\EnsureSignalingSecret;

Route::prefix('internal/signaling')
    ->middleware(EnsureSignalingSecret::class)
    ->group(function (): void {
        Route::post('/turn-credentials', [SignalingInternalController::class, 'turnCredentials']);
        Route::post('/reports', [SignalingInternalController::class, 'reportPeer']);
    });

