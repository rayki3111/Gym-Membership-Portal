<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Member;
use App\Models\BillingLog;
use App\Models\MembershipPlan;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class MemberSeeder extends Seeder {
    public function run(): void {
        $plans = MembershipPlan::all();

        $firstNames = [
            'James','Maria','John','Anna','Robert','Grace','Michael','Sofia',
            'David','Isabella','Daniel','Chloe','Matthew','Ella','Joshua',
            'Mia','Andrew','Lily','Ryan','Natalie','Kevin','Hannah','Brian',
            'Zoe','Eric','Audrey','Jason','Camille','Aaron','Beatrice'
        ];

        $lastNames = [
            'Santos','Reyes','Cruz','Garcia','Bautista','Ramos','Dela Cruz',
            'Mendoza','Torres','Flores','Rivera','Castillo','Morales','Aquino',
            'Villanueva','Fernandez','Lopez','Gomez','Ramirez','Hernandez',
            'Perez','Martinez','Navarro','Soriano','Salazar','Pascual',
            'Lim','Tan','Ong','Sy'
        ];

        for ($i = 0; $i < 30; $i++) {
            $plan  = $plans->random();
            $start = Carbon::now()->subMonths(rand(1, 6));
            $end   = $start->copy()->addMonths($plan->duration_months);

            $user = User::create([
                'name'     => $firstNames[$i] . ' ' . $lastNames[$i],
                'email'    => 'member' . ($i + 1) . '@gymportal.com',
                'password' => Hash::make('member1234'),
                'role'     => 'member',
                'status'   => 'active',
            ]);

            $member = Member::create([
                'user_id'            => $user->id,
                'membership_plan_id' => $plan->id,
                'phone'              => '09' . rand(100000000, 999999999),
                'birthdate'          => Carbon::now()->subYears(rand(18, 45))->toDateString(),
                'address'            => 'Cebu City, Philippines',
                'membership_start'   => $start->toDateString(),
                'membership_end'     => $end->toDateString(),
                'status'             => 'active',
            ]);

            // Spread billing statuses: roughly 40% Paid, 30% Overdue, 30% Unpaid
            if ($i < 12) {
                // Paid — due date in the past, paid a few days after due
                $dueDate  = $start->copy()->addDays(7);
                $paidDate = $dueDate->copy()->addDays(rand(1, 5));

                BillingLog::create([
                    'member_id'          => $member->id,
                    'membership_plan_id' => $plan->id,
                    'amount'             => $plan->fee,
                    'due_date'           => $dueDate->toDateString(),
                    'paid_date'          => $paidDate->toDateString(),
                    'status'             => 'Paid',
                    'notes'              => 'Payment received.',
                ]);

            } elseif ($i < 21) {
                // Overdue — due date is in the past, never paid
                $dueDate = Carbon::now()->subDays(rand(10, 45));

                BillingLog::create([
                    'member_id'          => $member->id,
                    'membership_plan_id' => $plan->id,
                    'amount'             => $plan->fee,
                    'due_date'           => $dueDate->toDateString(),
                    'paid_date'          => null,
                    'status'             => 'Overdue',
                    'notes'              => 'Payment not received past due date.',
                ]);

            } else {
                // Unpaid — due date coming up soon
                $dueDate = Carbon::now()->addDays(rand(1, 14));

                BillingLog::create([
                    'member_id'          => $member->id,
                    'membership_plan_id' => $plan->id,
                    'amount'             => $plan->fee,
                    'due_date'           => $dueDate->toDateString(),
                    'paid_date'          => null,
                    'status'             => 'Unpaid',
                    'notes'              => 'Initial billing upon registration.',
                ]);
            }
        }
    }
}