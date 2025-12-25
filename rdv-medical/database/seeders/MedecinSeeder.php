<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Medecin;
use App\Models\User;
use App\Models\Specialite;

class MedecinSeeder extends Seeder
{
    public function run()
    {
        $user = User::where('role', 'medecin')->first();
        $specialite = Specialite::first();

        Medecin::create([
            'user_id' => $user->id,
            'specialite_id' => $specialite->id,
            'ville' => 'Rabat',
            'telephone' => '0612345678'
        ]);
    }
}