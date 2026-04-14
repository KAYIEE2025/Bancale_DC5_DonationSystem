<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Donation;

class DonationSeeder extends Seeder
{
    public function run(): void
    {
        $donations = [
            ['donor_id' => 1, 'campaign_id' => 1, 'amount' => 5000, 'payment_method' => 'gcash', 'status' => 'completed', 'donated_at' => '2024-01-15', 'notes' => 'Initial donation'],
            ['donor_id' => 2, 'campaign_id' => 1, 'amount' => 10000, 'payment_method' => 'bank_transfer', 'status' => 'completed', 'donated_at' => '2024-02-01', 'notes' => null],
            ['donor_id' => 3, 'campaign_id' => 2, 'amount' => 50000, 'payment_method' => 'bank_transfer', 'status' => 'completed', 'donated_at' => '2025-01-10', 'notes' => 'From ABC Foundation'],
            ['donor_id' => 4, 'campaign_id' => 2, 'amount' => 100000, 'payment_method' => 'bank_transfer', 'status' => 'completed', 'donated_at' => '2025-02-14', 'notes' => 'Corporate donation'],
            ['donor_id' => 5, 'campaign_id' => 3, 'amount' => 2500, 'payment_method' => 'cash', 'status' => 'completed', 'donated_at' => '2026-03-05', 'notes' => null],
            ['donor_id' => 1, 'campaign_id' => 3, 'amount' => 7500, 'payment_method' => 'gcash', 'status' => 'pending', 'donated_at' => '2026-03-20', 'notes' => 'Follow up needed'],
        ];

        foreach ($donations as $donation) {
            Donation::create($donation);
        }
    }
}
