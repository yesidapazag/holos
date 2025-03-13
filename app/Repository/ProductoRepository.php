<?php

namespace App\Repository;

use App\Models\Producto;
use App\Models\Saldo;
use Illuminate\Database\Eloquent\Collection;

class ProductoRepository{
    protected $model;
    protected $saldo;

    public function __construct(Producto $producto, Saldo $saldo)
    {
        $this->model = $producto;
        $this->saldo = $saldo;
    }
    function findById(int $id) : Producto | null {
        return $this->model->find($id);
    }

    function buscarProductoFromSaldo($buscar, $idAlmacen) : Collection {
        
        $productos = $this->saldo
                            ->where('cantidad', '<>', 0)
                            ->where('idAlmacen', $idAlmacen)
                            ->whereHas('producto', function($q) use ($buscar){
                                $q->search($buscar);
                            })
                            ->with(['tipoProducto','unidadMedida','producto' => function($q) use ($buscar){
                                $q->search($buscar);
                            }, 'producto.conversiones'])
                            /* ->toSql();
                            dd($productos); */
                            ->limit(100)->get();
        return $productos;
    }
    function searchProduct($search) : Collection {
        return $this->model::when(!empty($search), function($q) use ($search){
                                $q->search($search);
                            })
                            ->with('unidadMedida','tipo')
                            ->limit(100)
                            ->get();
    }
}