<?php

namespace App\Repository;

use App\Models\Empleado;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Collection;

class ProductoRepository{
    protected $model;

    public function __construct(Producto $producto)
    {
        $this->model = $producto;
    }

    function buscarProducto($servicio, $buscar) : Collection {
        $productos = $this->model::when(!empty($buscar), function($q) use ($buscar){
                                    $q->search($buscar)->get();
                                })
                                ->with('tipo','unidadMedida')
                                ->get();
        return $productos;
    }
}