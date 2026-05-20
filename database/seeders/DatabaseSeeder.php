<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Avion;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Insertamos 3 aviones iniciales directamente desde código
        Avion::create(['modelo' => 'Boeing 737 MAX', 'capacidad_pasajeros' => 180]);
        Avion::create(['modelo' => 'Airbus A320neo', 'capacidad_pasajeros' => 150]);
        Avion::create(['modelo' => 'Embraer E195', 'capacidad_pasajeros' => 120]);
    }
}