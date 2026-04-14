<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Campaign;

class CampaignSeeder extends Seeder
{
    public function run(): void
    {
        $campaigns = [
            [
                'name' => 'Typhoon Relief Fund',
                'description' => 'Help victims of the recent typhoon in Visayas.',
                'goal_amount' => 500000,
                'start_date' => '2024-01-01',
                'end_date' => '2024-06-30',
                'status' => 'completed',
            ],
            [
                'name' => 'School Building Project',
                'description' => 'Build a new classroom for underprivileged students.',
                'goal_amount' => 1000000,
                'start_date' => '2025-01-01',
                'end_date' => '2025-12-31',
                'status' => 'active',
            ],
            [
                'name' => 'Medical Mission 2026',
                'description' => 'Free medical checkup for remote barangays.',
                'goal_amount' => 250000,
                'start_date' => '2026-03-01',
                'end_date' => '2026-12-31',
                'status' => 'active',
            ],
        ];

        foreach ($campaigns as $campaign) {
            Campaign::create($campaign);
        }
    }
}
