<?php

use App\Http\Controllers\Api\DokuWebhookController;
use App\Http\Controllers\Api\PaymentWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/webhooks/payment', [PaymentWebhookController::class, 'handle']);

Route::post('/webhooks/doku/payment', [DokuWebhookController::class, 'handle'])
    ->name('webhooks.doku');
