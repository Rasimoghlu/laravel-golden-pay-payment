<?php

use Illuminate\Support\Facades\Route;
use Sarkhanrasimoghlu\GoldenPay\Http\Controllers\ReturnController;

Route::get('/golden-pay/return', [ReturnController::class, 'handle'])
    ->name('golden-pay.return');

Route::get('/golden-pay/return/{paymentKey}', [ReturnController::class, 'handle'])
    ->name('golden-pay.return.key');
