<?php

namespace Database\Seeders;

use App\Models\TipoProducto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipoProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            ['descripcion' => 'Material', 'esConsumible' => false],
            ['descripcion' => 'Repuesto', 'esConsumible' => true],
            ['descripcion' => 'Insumo', 'esConsumible' => true],
            ['descripcion' => 'Equipo', 'esConsumible' => false],
        ];

        foreach ($datas as $item) {
            TipoProducto::create($item);
        }
    }
}
