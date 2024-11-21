<?php

namespace Database\Seeders;

use App\Models\OtmModalidadAtencion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OtmModalidadAtencionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            'Personal Propio', 'Serv. de Terceros'
        ];
        foreach ($datas as $item) {
            OtmModalidadAtencion::create(['descripcion' => $item]);
        }
    }
}
