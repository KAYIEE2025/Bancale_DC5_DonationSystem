<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;

// Public Landing Page
Route::get('/', function () {
    return Inertia::render('Welcome');
});

// Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::resource('donors', DonorController::class);
    Route::resource('donations', DonationController::class);
    Route::resource('campaigns', CampaignController::class);
    Route::resource('users', UserController::class);
    
    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/donation-summary', [ReportController::class, 'donationSummary'])->name('reports.donation-summary');
    Route::get('/reports/donor-analytics', [ReportController::class, 'donorAnalytics'])->name('reports.donor-analytics');
    Route::get('/reports/campaign-performance', [ReportController::class, 'campaignPerformance'])->name('reports.campaign-performance');
});

require __DIR__.'/auth.php';
