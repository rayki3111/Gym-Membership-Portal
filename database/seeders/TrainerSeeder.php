<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Trainer;
use Illuminate\Support\Facades\Hash;

class TrainerSeeder extends Seeder {
    public function run(): void {
        $firstNames = [
            'Carlo','Nina','Marco','Lea','Paolo','Rina','Diego','Vera',
            'Luis','Tina','Victor','Rosa','Ramon','Clara','Dante','Luz',
            'Felix','Alma','Gino','Dina','Hector','Faye','Ivan','Gloria',
            'Jorge','Helen','Kurt','Irma','Leon','Jane'
        ];

        $lastNames = [
            'Aguilar','Dela Torre','Espinosa','Fuentes','Guevara','Hidalgo',
            'Ibanez','Jacinto','Kintanar','Llamas','Maceda','Narciso',
            'Ocampo','Padilla','Quinto','Rosario','Salamanca','Tamayo',
            'Umali','Valdez','Wenceslao','Xavier','Yap','Zamora',
            'Alcantara','Bello','Corpuz','Delos Reyes','Enriquez','Fontanilla'
        ];

        $specializations = [
            'Weight Training', 'Cardio', 'Yoga', 'CrossFit',
            'Martial Arts', 'Pilates', 'Swimming', 'Boxing'
        ];

        for ($i = 0; $i < 30; $i++) {
            $user = User::create([
                'name'     => $firstNames[$i] . ' ' . $lastNames[$i],
                'email'    => 'trainer' . ($i + 1) . '@gymportal.com',
                'password' => Hash::make('trainer1234'),
                'role'     => 'trainer',
                'status'   => 'active',
            ]);

            Trainer::create([
                'user_id'        => $user->id,
                'phone'          => '09' . rand(100000000, 999999999),
                'specialization' => $specializations[array_rand($specializations)],
                'license_image'  => null,
                'status'         => 'active',
            ]);
        }
    }
}