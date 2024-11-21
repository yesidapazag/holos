<?php

namespace Database\Seeders;

use App\Models\OtmEstadoEquipo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OtmEstadoEquipoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            'Operativo', 'Inoperativo', 'Operativo sin uso'
        ];
        foreach ($datas as $item) {
            OtmEstadoEquipo::create(['descripcion' => $item]);
        }
    }
}
