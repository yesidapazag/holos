<?php

namespace Database\Seeders;

use App\Models\OtmPrioridad;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OtmPrioridadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            'Programado', 'Urgente', 'Muy Urgente'
        ];
        foreach ($datas as $item) {
            OtmPrioridad::create(['descripcion' => $item]);
        }
    }
}
