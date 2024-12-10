<?php

namespace App\Service;

use App\Repository\ProductoRepository;
use Illuminate\Database\Eloquent\Collection;

class ProductoService{

    protected $productoRepository;

    public function __construct(ProductoRepository $repository)
    {
        $this->productoRepository = $repository;
    }

    function buscarProducto($servicio, $buscar) : array {
        $productos = $this->productoRepository->buscarProducto($servicio, $buscar);
        
        $productos = $productos->map(function($item){
                                $resp['id']             = $item->id;
                                $resp['text']           = '('.$item->codigo.') '.$item->descripcion;
                                $resp['marca']          = $item->marca;
                                $resp['codigo']         = $item->codigo;
                                $resp['idUnidadMedida'] = $item->unidadMedida->id;
                                $resp['unidadMedida']   = $item->unidadMedida->descripcion;
                                $resp['idTipo']         = $item->tipo->id;
                                $resp['tipo']           = $item->tipo->descripcion;

                                return $resp;
                            })->toArray();
        return $productos;
    }
}