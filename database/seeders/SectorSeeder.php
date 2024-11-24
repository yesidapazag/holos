<?php

namespace Database\Seeders;

use App\Models\Sector;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SectorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            'Sector A','Sector B','Sector C','Sector D', 'Sector E'
        ];

        foreach ($datas as $item) {
            Sector::create(['descripcion' => $item]);
        }
    }
}
