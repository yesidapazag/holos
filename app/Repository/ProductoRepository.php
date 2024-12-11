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

    function buscarProductoFromSaldo($servicio, $buscar) : Collection {
        $productos = $this->saldo::where('cantidad', '<>', 0)
                            ->whereHas('almacen', function($q) use ($servicio){
                                $q->where('idServicio', $servicio);
                            })->whereHas('producto', function($q) use ($buscar){
                                $q->search($buscar);
                            })
                            ->with(['tipoProducto','unidadMedida','producto' => function($q) use ($buscar){
                                $q->search($buscar);
                            }])->get();
        return $productos;
    }
    function searchProduct($servicio, $search) : Collection {
        return $this->model::when(!empty($search), function($q) use ($search){
                                $q->search($search);
                            })
                            ->where('idServicio', $servicio)
                            ->with('unidadMedida','tipo')
                            ->get();
    }
}