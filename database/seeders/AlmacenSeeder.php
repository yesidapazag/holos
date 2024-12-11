<?php

namespace Database\Seeders;

use App\Models\Almacen;
use App\Models\Menu;
use App\Models\Producto;
use App\Models\Saldo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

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
            ['descripcion' => 'Almacen  Hospital', 'esActivo' => 1, 'saldos' => 1, 'idServicio' => null],
            ['descripcion' => 'Almacen Gestion de la Información', 'esActivo' => 1, 'saldos' => 1, 'idServicio' => 10],
            ['descripcion' => 'Almacen Electromecánica', 'esActivo' => 1, 'saldos' => 1, 'idServicio' => 28],
            ['descripcion' => 'Almacen Soporte Biomédico', 'esActivo' => 1, 'saldos' => 1, 'idServicio' => 29],
            ['descripcion' => 'Almacen Servicios Generales', 'esActivo' => 1, 'saldos' => 1, 'idServicio' => 30],
        ];

        foreach ($datas as $item) {
            Almacen::create($item);
        }

        
        Producto::factory()->count(500)->create();
        foreach (Producto::where('idTipoProducto', '<>', 4)->get() as $prod) {
            Saldo::create([
                'idAlmacen' => rand(2,5),
                'idProducto' => $prod->id,
                'idUnidadMedida' => $prod->idUnidadMedida,
                'idTipoProducto' => $prod->idTipoProducto,
                'marca' => $prod->marca,
                'precio' => $prod->precio,
                'cantidad' => rand(10,1000),
            ]);
        }
    }
}
