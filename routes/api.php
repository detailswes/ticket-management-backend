<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TokenController;
use App\Http\Middleware\EnsureTokenIsValid;
use Illuminate\Support\Facades\Route;

Route::post('generate-token', [TokenController::class, 'generateToken'])
    ->middleware('throttle:6,1');

Route::middleware([EnsureTokenIsValid::class, 'throttle:60,1'])->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::apiResource('tickets', TicketController::class);
});
