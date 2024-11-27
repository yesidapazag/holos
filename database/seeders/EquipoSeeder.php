<?php

namespace Database\Seeders;

use App\Models\Equipo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EquipoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            //AmbienteSeeder::class,
            //PisoSeeder::class,
            //SectorSeeder::class
        ]);
        Equipo::factory()->count(100)->create();
    }
}
