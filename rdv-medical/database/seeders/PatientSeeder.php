<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Patient;
use App\Models\User;

class PatientSeeder extends Seeder
{
    public function run()
    {
        $user = User::where('role', 'patient')->first();

        Patient::create([
            'user_id' => $user->id,
            'date_naissance' => '1999-05-10',
            'sexe' => 'H'
        ]);
    }
}
