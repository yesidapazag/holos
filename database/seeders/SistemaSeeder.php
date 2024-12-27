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
            'ACCESORIOS',
            'SISTEMA DE TELEFONIA',
            'SISTEMA DE EQUIPAMIENTO OFIMATICO',
            'BIOMEDICO - HEMOTERAPIA',
            'BIOMEDICO - LABORATORIO',
            'SISTEMA DE COMUNICACION POR RADIO VHF/HF',
            'SISTEMA DE CONTROL DE ACCESOS Y SEGURIDAD',
            'SISTEMA DE SONIDO AMBIENTAL Y PERIFONEO (EQUIPO DE FARMACIA)',
            'SISTEMA DE CABLEADO ESTRUCTURADO',
            'SISTEMA DE TELEVISION (CATV)',
            'SISTEMA DE VIDEO VIGILANCIA (CCTV)'
        ];
        foreach ($datas as $value) {
            Sistema::create(['descripcion' => $value]);
        }
    }
}
