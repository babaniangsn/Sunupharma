<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ChariowWebhookController;

Route::post('/webhooks/chariow', [ChariowWebhookController::class, 'handleWebhook'])->name('api.webhooks.chariow');
