<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MembershipPlan;

class MembershipPlanSeeder extends Seeder {
    public function run(): void {
        $plans = [
            [
                'name'            => 'Basic',
                'description'     => 'Access to gym floor and basic equipment.',
                'fee'             => 500.00,
                'duration_months' => 1,
                'status'          => 'active',
            ],
            [
                'name'            => 'VIP',
                'description'     => 'Full access including classes and locker room.',
                'fee'             => 1200.00,
                'duration_months' => 1,
                'status'          => 'active',
            ],
            [
                'name'            => 'Annual',
                'description'     => 'Full access for one year at a discounted rate.',
                'fee'             => 10000.00,
                'duration_months' => 12,
                'status'          => 'active',
            ],
        ];

        foreach ($plans as $plan) {
            MembershipPlan::create($plan);
        }
    }
}