<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;
use App\Models\Trainer;
use App\Models\TrainerAssignment;
use Carbon\Carbon;

class TrainerAssignmentSeeder extends Seeder {
    public function run(): void {
        $members = Member::all()->shuffle()->take(15);
        $trainers = Trainer::where('status', 'active')->get();

        foreach ($members as $member) {
            $trainer = $trainers->random();
            $start   = Carbon::now()->subWeeks(rand(1, 8));
            $end     = $start->copy()->addMonths(1);

            TrainerAssignment::create([
                'member_id'  => $member->id,
                'trainer_id' => $trainer->id,
                'start_date' => $start->toDateString(),
                'end_date'   => $end->toDateString(),
                'status'     => 'active',
            ]);
        }
    }
}