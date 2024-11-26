<?php

namespace Database\Seeders;

use App\Models\Conversion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConversionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $conversiones = [
            // Conversiones entre unidades de volumen
            ['idUnidadorigen' => 1, 'idUnidadDestino' => 2, 'factor' => 1000], // 1 Litro = 1000 Mililitros
            ['idUnidadorigen' => 2, 'idUnidadDestino' => 1, 'factor' => 0.001], // 1 Mililitro = 0.001 Litros
            ['idUnidadorigen' => 3, 'idUnidadDestino' => 1, 'factor' => 3.78541], // 1 Galón = 3.78541 Litros
            ['idUnidadorigen' => 1, 'idUnidadDestino' => 3, 'factor' => 1 / 3.78541], // 1 Litro = 0.264172 Galón
        
            // Conversiones entre unidades de masa
            ['idUnidadorigen' => 6, 'idUnidadDestino' => 7, 'factor' => 1000], // 1 Kilogramo = 1000 Gramos
            ['idUnidadorigen' => 7, 'idUnidadDestino' => 6, 'factor' => 0.001], // 1 Gramo = 0.001 Kilogramo
        ];

        foreach ($conversiones as $item) {
            Conversion::create($item);
        }
    }
}
