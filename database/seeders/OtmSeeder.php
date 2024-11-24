<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OtmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            OtmEstadoEquipoSeeder::class,
            OtmModalidadAtencionSeeder::class,
            OtmPrioridadSeeder::class,
            OtmTipoMantenimientoSeeder::class,
            AmbienteSeeder::class,
            TipoEquipoSeeder::class
        ]);
    }
}
