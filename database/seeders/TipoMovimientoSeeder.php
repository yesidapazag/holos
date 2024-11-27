<?php

namespace Database\Seeders;

use App\Models\TipoMovimiento;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipoMovimientoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            ['descripcion' => 'COMPRA', 'tipoMov' => 'E'],
            ['descripcion' => 'DISTRIBUCION', 'tipoMov' => 'S'],
            ['descripcion' => 'OTM', 'tipoMov' => 'S'],
            ['descripcion' => 'AJUSTE INVENTARIO', 'tipoMov' => 'E'],
            ['descripcion' => 'AJUSTE INVENTARIO', 'tipoMov' => 'S'],
        ];
        foreach ($datas as $item) {
            TipoMovimiento::create($item);
        }
    }
}
