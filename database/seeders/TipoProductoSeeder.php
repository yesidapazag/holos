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
            ['descripcion' => 'material', 'esConsumible' => false],
            ['descripcion' => 'respuesto', 'esConsumible' => true],
            ['descripcion' => 'insumo', 'esConsumible' => true],
        ];

        foreach ($datas as $item) {
            TipoProducto::create($item);
        }
    }
}
