<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Campaign;

class DonationApiController extends Controller
{
    public function index()
    {
        $donations = Donation::with(['donor', 'campaign'])
            ->latest()
            ->take(10)
            ->get();

        return response()->json($donations);
    }

    public function stats()
    {
        $totalDonations = Donation::where('status', 'completed')->sum('amount');
        $totalDonors = Donor::count();
        $totalCampaigns = Campaign::count();
        $activeCampaigns = Campaign::where('status', 'active')->count();
        $recentDonations = Donation::with('donor')
            ->where('status', 'completed')
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'total_donations' => $totalDonations,
            'total_donors' => $totalDonors,
            'total_campaigns' => $totalCampaigns,
            'active_campaigns' => $activeCampaigns,
            'recent_donations' => $recentDonations,
        ]);
    }
}
