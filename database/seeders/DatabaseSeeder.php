<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $this->call([
            MembershipPlanSeeder::class,
            AdminSeeder::class,
            MemberSeeder::class,
            TrainerSeeder::class,
            TrainerAssignmentSeeder::class,
        ]);
    }
}