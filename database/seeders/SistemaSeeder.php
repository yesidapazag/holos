<?php

namespace Database\Seeders;

use App\Models\Sistema;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SistemaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            ['descripcion' => 'ACCESORIOS', 'idServicio' => 10],
            ['descripcion' => 'SISTEMA DE TELEFONIA', 'idServicio' => 10],
            ['descripcion' => 'SISTEMA DE EQUIPAMIENTO OFIMATICO', 'idServicio' => 10],
            ['descripcion' => 'BIOMEDICO - HEMOTERAPIA', 'idServicio' => 10],
            ['descripcion' => 'BIOMEDICO - LABORATORIO', 'idServicio' => 10],
            ['descripcion' => 'SISTEMA DE COMUNICACION POR RADIO VHF/HF', 'idServicio' => 10],
            ['descripcion' => 'SISTEMA DE CONTROL DE ACCESOS Y SEGURIDAD', 'idServicio' => 10],
            ['descripcion' => 'SISTEMA DE SONIDO AMBIENTAL Y PERIFONEO (EQUIPO DE FARMACIA)', 'idServicio' => 10],
            ['descripcion' => 'SISTEMA DE CABLEADO ESTRUCTURADO', 'idServicio' => 10],
            ['descripcion' => 'SISTEMA DE TELEVISION (CATV)', 'idServicio' => 10],
            ['descripcion' => 'SISTEMA DE VIDEO VIGILANCIA (CCTV)', 'idServicio' => 10],
        ];
        foreach ($datas as $item) {
            Sistema::create($item);
        }
    }
}
