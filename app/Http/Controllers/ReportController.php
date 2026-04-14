<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Donor;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    /**
     * Display the reports dashboard.
     */
    public function index(): Response
    {
        // Get overview statistics
        $totalDonations = Donation::where('status', 'completed')->sum('amount');
        $totalDonors = Donor::count();
        $totalCampaigns = Campaign::count();
        $activeCampaigns = Campaign::where('status', 'active')->count();

        // Get recent donations
        $recentDonations = Donation::with(['donor', 'campaign'])
            ->where('status', 'completed')
            ->orderBy('donated_at', 'desc')
            ->limit(10)
            ->get();

        // Get monthly trends for the last 6 months
        $monthlyTrends = Donation::where('status', 'completed')
            ->where('donated_at', '>=', now()->subMonths(6))
            ->selectRaw('DATE_FORMAT(donated_at, "%Y-%m") as month, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Get top donors
        $topDonors = Donor::withSum(['donations' => function ($query) {
            $query->where('status', 'completed');
        }], 'amount')
            ->orderByDesc('donations_sum_amount')
            ->limit(10)
            ->get();

        // Get campaign performance
        $campaignPerformance = Campaign::withSum(['donations' => function ($query) {
            $query->where('status', 'completed');
        }], 'amount')
            ->withCount(['donations' => function ($query) {
                $query->where('status', 'completed');
            }])
            ->orderByDesc('donations_sum_amount')
            ->limit(5)
            ->get();

        // Payment method breakdown
        $paymentMethods = Donation::where('status', 'completed')
            ->selectRaw('payment_method, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('payment_method')
            ->orderByDesc('total')
            ->get();

        return Inertia::render('Reports/Index', [
            'stats' => [
                'total_donations' => $totalDonations,
                'total_donors' => $totalDonors,
                'total_campaigns' => $totalCampaigns,
                'active_campaigns' => $activeCampaigns,
            ],
            'recent_donations' => $recentDonations,
            'monthly_trends' => $monthlyTrends,
            'top_donors' => $topDonors,
            'campaign_performance' => $campaignPerformance,
            'payment_methods' => $paymentMethods,
        ]);
    }

    /**
     * Display donation summary report.
     */
    public function donationSummary(Request $request): Response
    {
        $startDate = $request->get('start_date', now()->subMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $donations = Donation::with(['donor', 'campaign'])
            ->where('status', 'completed')
            ->whereBetween('donated_at', [$startDate, $endDate])
            ->orderBy('donated_at', 'desc')
            ->get();

        $summary = [
            'total_amount' => $donations->sum('amount'),
            'total_count' => $donations->count(),
            'average_amount' => $donations->avg('amount'),
            'largest_donation' => $donations->max('amount'),
            'smallest_donation' => $donations->min('amount'),
        ];

        return Inertia::render('Reports/DonationSummary', [
            'donations' => $donations,
            'summary' => $summary,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }

    /**
     * Display donor analytics report.
     */
    public function donorAnalytics(): Response
    {
        // Get donor statistics
        $totalDonors = Donor::count();
        $activeDonors = Donor::whereHas('donations', function ($query) {
            $query->where('donated_at', '>=', now()->subMonths(6));
        })->count();

        // Get new donors per month for the last 6 months
        $newDonorsPerMonth = Donor::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Get donor retention data
        $donorRetention = Donor::withCount(['donations' => function ($query) {
            $query->where('status', 'completed');
        }])
            ->get()
            ->groupBy(function ($donor) {
                return $donor->donations_count > 1 ? 'returning' : 'one-time';
            });

        // Get top donors by total donation amount
        $topDonors = Donor::withSum(['donations' => function ($query) {
            $query->where('status', 'completed');
        }], 'amount')
            ->withCount(['donations' => function ($query) {
                $query->where('status', 'completed');
            }])
            ->orderByDesc('donations_sum_amount')
            ->limit(20)
            ->get();

        // Get geographic distribution (using address field since city doesn't exist)
        $geographicDistribution = Donor::selectRaw('SUBSTRING_INDEX(address, ",", 1) as location, COUNT(*) as count')
            ->whereNotNull('address')
            ->groupBy('location')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return Inertia::render('Reports/DonorAnalytics', [
            'stats' => [
                'total_donors' => $totalDonors,
                'active_donors' => $activeDonors,
                'retention_rate' => $totalDonors > 0 ? round(($activeDonors / $totalDonors) * 100, 2) : 0,
            ],
            'new_donors_per_month' => $newDonorsPerMonth,
            'donor_retention' => [
                'returning' => $donorRetention->get('returning', collect())->count(),
                'one_time' => $donorRetention->get('one-time', collect())->count(),
            ],
            'top_donors' => $topDonors,
            'geographic_distribution' => $geographicDistribution,
        ]);
    }

    /**
     * Display campaign performance report.
     */
    public function campaignPerformance(): Response
    {
        // Get all campaigns with performance metrics
        $campaigns = Campaign::withSum(['donations' => function ($query) {
            $query->where('status', 'completed');
        }], 'amount')
            ->withCount(['donations' => function ($query) {
                $query->where('status', 'completed');
            }])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get status breakdown
        $statusBreakdown = Campaign::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->orderByDesc('count')
            ->get();

        // Get goal achievement data
        $goalAchievement = Campaign::withSum(['donations' => function ($query) {
            $query->where('status', 'completed');
        }], 'amount')
            ->get()
            ->map(function ($campaign) {
                return [
                    'name' => $campaign->name,
                    'goal' => $campaign->goal_amount,
                    'raised' => $campaign->donations_sum_amount ?? 0,
                    'percentage' => $campaign->goal_amount > 0 ? (($campaign->donations_sum_amount ?? 0) / $campaign->goal_amount) * 100 : 0,
                    'status' => $campaign->status,
                ];
            })
            ->sortByDesc('percentage')
            ->take(10)
            ->values();

        return Inertia::render('Reports/CampaignPerformance', [
            'campaigns' => $campaigns,
            'status_breakdown' => $statusBreakdown,
            'goal_achievement' => $goalAchievement,
        ]);
    }
}
