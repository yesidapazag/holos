<?php

namespace Database\Seeders;

use App\Models\Ambiente;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AmbienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('ALTER TABLE ambientes AUTO_INCREMENT = 1');
        for ($i=0; $i < 20; $i++) { 
            Ambiente::create(['descripcion' => 'Ambiente '.($i+1), 'codigo' => 'Amb '.($i+1)]);
        }
    }
}
