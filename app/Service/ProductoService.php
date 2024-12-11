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
                                $resp['id']             = $item->producto->id;
                                $resp['text']           = '('.$item->producto->codigo.') '.$item->producto->descripcion;
                                $resp['marca']          = $item->marca;
                                $resp['codigo']         = $item->producto->codigo;
                                $resp['idUnidadMedida'] = $item->unidadMedida->id;
                                $resp['unidadMedida']   = $item->unidadMedida->descripcion;
                                $resp['idTipo']         = $item->tipoProducto->id;
                                $resp['tipo']           = $item->tipoProducto->descripcion;
                                $resp['precio']         = $item->precio;

                                return $resp;
                            })->toArray();
        return $productos;
    }
}