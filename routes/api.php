<?php

use App\Http\Controllers\Api\WebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/webhooks/shopee/orders', [WebhookController::class, 'handleShopeeOrder']);
