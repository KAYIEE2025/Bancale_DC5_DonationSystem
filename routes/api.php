<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DonationApiController;

Route::get('/donations', [DonationApiController::class, 'index']);
Route::get('/stats', [DonationApiController::class, 'stats']);