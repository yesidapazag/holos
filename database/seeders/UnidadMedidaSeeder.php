<?php

namespace Database\Seeders;

use App\Models\UnidadMedida;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnidadMedidaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            ['descripcion' => 'Litro', 'abreviatura' => 'L'],
            ['descripcion' => 'Mililitro', 'abreviatura' => 'mL'],
            ['descripcion' => 'Galon', 'abreviatura' => 'gal'],
            ['descripcion' => 'Metro', 'abreviatura' => 'm'],
            ['descripcion' => 'Centimetro', 'abreviatura' => 'cm'],
            ['descripcion' => 'Kilogramo', 'abreviatura' => 'kg'],
            ['descripcion' => 'Gramo', 'abreviatura' => 'g'],
        ];

        foreach ($datas as $item) {
            UnidadMedida::create($item);
        }
    }
}
