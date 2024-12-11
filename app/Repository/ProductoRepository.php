<?php

namespace App\Repository;

use App\Models\Empleado;
use App\Models\Producto;
use App\Models\Saldo;
use Illuminate\Database\Eloquent\Collection;

class ProductoRepository{
    protected $model;

    public function __construct(Producto $producto)
    {
        $this->model = $producto;
    }

    function buscarProducto($servicio, $buscar) : Collection {
        /* $productos = $this->model::when(!empty($buscar), function($q) use ($buscar){
                                    $q->search($buscar)->get();
                                })
                                ->whereHas('saldo', function($q){
                                    $q->where();
                                })
                                ->with(['tipo','unidadMedida','saldo' => function($q){
                                    $q->where();
                                }])
                                ->get(); */
        $productos = Saldo::where('cantidad', '<>', 0)
                            ->whereHas('almacen', function($q) use ($servicio){
                                $q->where('idServicio', $servicio);
                            })->whereHas('producto', function($q) use ($buscar){
                                $q->search($buscar);
                            })
                            ->with(['tipoProducto','unidadMedida','producto' => function($q) use ($buscar){
                                $q->search($buscar);
                            }])->get();
                            
        /* $productos = Saldo::join('producto as p', 'p.id', '=', 'saldo.idProducto')
                            ->join('almacen as a', 'a.id', '=', 'saldo.idAlmacen')
                            ->join('unidad_medida as um', 'um.id', '=', 'saldo.idUnidadMedida')
                            ->join('tipo_producto as tp', 'tp.id', '=', 'saldo.idTipoProducto')
                            ->where(function($query) use ($buscar) {
                                $query->where('p.descripcion', 'like', '%'.$buscar.'%')
                                      ->orWhere('p.codigo', 'like', '%'.$buscar.'%');
                            })
                            ->where('a.idServicio', $servicio)
                            ->where('saldo.cantidad', '<>', 0)
                            ->select(
                                'p.id',
                                'p.descripcion as text',
                                'saldo.marca',
                                'p.codigo',
                                'saldo.idUnidadMedida',
                                'um.descripcion as unidadMedida',
                                'saldo.idTipoProducto as idTipo',
                                'tp.descripcion as tipo',
                                'saldo.precio'
                            )
                            ->get(); */
        return $productos;
    }
}