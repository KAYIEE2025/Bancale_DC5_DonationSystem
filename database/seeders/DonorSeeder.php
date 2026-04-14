<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Donor;

class DonorSeeder extends Seeder
{
    public function run(): void
    {
        $donors = [
            ['name' => 'Juan dela Cruz', 'email' => 'juan@email.com', 'phone' => '09171234567', 'address' => 'Cebu City', 'type' => 'individual'],
            ['name' => 'Maria Santos', 'email' => 'maria@email.com', 'phone' => '09181234567', 'address' => 'Mandaue City', 'type' => 'individual'],
            ['name' => 'ABC Foundation', 'email' => 'abc@foundation.com', 'phone' => '09191234567', 'address' => 'Makati City', 'type' => 'organization'],
            ['name' => 'XYZ Corporation', 'email' => 'xyz@corp.com', 'phone' => '09201234567', 'address' => 'BGC, Taguig', 'type' => 'organization'],
            ['name' => 'Pedro Reyes', 'email' => 'pedro@email.com', 'phone' => '09211234567', 'address' => 'Lapu-Lapu City', 'type' => 'individual'],
        ];

        foreach ($donors as $donor) {
            Donor::create($donor);
        }
    }
}
