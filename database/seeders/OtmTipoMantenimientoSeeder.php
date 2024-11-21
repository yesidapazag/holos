<?php

namespace Database\Seeders;

use App\Models\OtmTipoMantenimiento;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OtmTipoMantenimientoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            'Preventivo', 'Correctivo'
        ];
        foreach ($datas as $item) {
            OtmTipoMantenimiento::create(['descripcion' => $item]);
        }
    }
}
