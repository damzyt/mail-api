<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\EmailController;
use App\Http\Middleware\ApiMiddleware;

Route::prefix('v1')
    ->middleware(ApiMiddleware::class) 
    ->post('/emails', [EmailController::class, 'send']);
