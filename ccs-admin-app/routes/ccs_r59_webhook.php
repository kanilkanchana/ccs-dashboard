<?php
use Illuminate\Support\Facades\Route;
Route::post('/customer/ycloud-email-confirmation',[\App\Http\Controllers\CcsR59WebhookController::class,'receive'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class])
    ->name('customer.r59.webhook');
