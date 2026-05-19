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

            BillingLog::create([
                'member_id'          => $member->id,
                'membership_plan_id' => $plan->id,
                'amount'             => $plan->fee,
                'due_date'           => $start->copy()->addDays(7)->toDateString(),
                'status'             => 'Unpaid',
                'notes'              => 'Initial billing upon registration.',
            ]);
        }
    }
}