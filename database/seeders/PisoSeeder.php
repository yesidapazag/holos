<?php

namespace Database\Seeders;

use App\Models\Piso;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PisoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            '1','2','3'
        ];

        foreach ($datas as $item) {
            Piso::create(['descripcion' => $item]);
        }
    }
}
