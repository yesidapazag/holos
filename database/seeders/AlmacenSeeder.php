<?php

namespace Database\Seeders;

use App\Models\Almacen;
use App\Models\Producto;
use App\Models\Saldo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AlmacenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            ProductoSeeder::class,
            TipoMovimientoSeeder::class
        ]);
        $datas = [
            ['descripcion' => 'Almacen de Hospital', 'esActivo' => 1, 'saldos' => 1],
            ['descripcion' => 'Almacen de Ingenieria Hospitalaria', 'esActivo' => 1, 'saldos' => 1],
            ['descripcion' => 'Almacen de Gestion de la Información', 'esActivo' => 1, 'saldos' => 1],
        ];

        foreach ($datas as $item) {
            Almacen::create($item);
        }
        
        Producto::factory()->count(100)->create();
        foreach (Producto::where('idTipoProducto', '<>', 4)->get() as $prod) {
            Saldo::create([
                'idAlmacen' => rand(2,3),
                'idProducto' => $prod->id,
                'idUnidadMedida' => $prod->idUnidadMedida,
                'idTipoProducto' => $prod->idTipoProducto,
                'marca' => $prod->marca,
                'cantidad' => rand(10,1000)
            ]);
        }
    }
}
