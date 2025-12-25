<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\RendezVous;
use App\Models\Patient;
use App\Models\Medecin;

class RendezVousSeeder extends Seeder
{
    public function run()
    {
        RendezVous::create([
            'patient_id' => Patient::first()->id,
            'medecin_id' => Medecin::first()->id,
            'date' => now()->addDays(2)->toDateString(),
            'heure' => '10:00',
            'statut' => 'en_attente'
        ]);
    }

}
