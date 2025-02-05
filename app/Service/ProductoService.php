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

        $productos = $this->productoRepository->buscarProductoFromSaldo($servicio, $buscar);
        
        $productos = $productos->map(function($item){
                                $resp['id']             = $item->producto->id;
                                $resp['text']           = '('.$item->producto->codigo.') '.$item->producto->descripcion;
                                $resp['marca']          = $item->marca;
                                $resp['codigo']         = $item->producto->codigo;
                                $resp['nombre']         = $item->producto->descripcion;
                                $resp['idUnidadMedida'] = $item->unidadMedida->id;
                                $resp['unidadMedida']   = $item->unidadMedida->descripcion;
                                $resp['idTipo']         = $item->tipoProducto->id;
                                $resp['tipo']           = $item->tipoProducto->descripcion;
                                $resp['precio']         = $item->precio;
                                $resp['saldo']          = $item->cantidad;

                                return $resp;
                            })->toArray();
        /* $productos = $this->productoRepository->searchProduct($servicio, $buscar);
        $productos = $productos->map(function($item){
            $resp['id']             = $item->id;
            $resp['text']           = '('.$item->codigo.') '.$item->descripcion;
            $resp['marca']          = $item->marca;
            $resp['codigo']         = $item->codigo;
            $resp['nombre']         = $item->descripcion;
            $resp['idUnidadMedida'] = $item->unidadMedida->id;
            $resp['unidadMedida']   = $item->unidadMedida->descripcion;
            $resp['idTipo']         = $item->tipo->id;
            $resp['tipo']           = $item->tipo->descripcion;
            $resp['precio']         = $item->precio;

            return $resp;
        })->toArray(); */
        return $productos;
    }
    function searchProducto($buscar, string $type, int | null $idAlmacen) : array {

        if($type == 'S'){
            $productos = $this->productoRepository->buscarProductoFromSaldo($buscar, $idAlmacen);
            
            $productos = $productos->map(function($item){
                $resp['id']             = $item->producto->id;
                $resp['text']           = '('.$item->producto->codigo.') '.$item->producto->descripcion;
                $resp['marca']          = $item->marca;
                $resp['codigo']         = $item->producto->codigo;
                $resp['nombre']         = $item->producto->descripcion;
                $resp['idUnidadMedida'] = $item->unidadMedida->id;
                $resp['unidadMedida']   = $item->unidadMedida->descripcion;
                $resp['idTipoProducto'] = $item->tipoProducto->id;
                $resp['tipo']           = $item->tipoProducto->descripcion;
                $resp['precio']         = $item->precio;
                $resp['saldo']          = $item->cantidad;

                return $resp;
            })->toArray();
        }else{
            $productos = $this->productoRepository->searchProduct($buscar, $idAlmacen);
            $productos = $productos->map(function($item){
                $resp['id']             = $item->id;
                $resp['text']           = '('.$item->codigo.') '.$item->descripcion;
                $resp['marca']          = $item->marca;
                $resp['codigo']         = $item->codigo;
                $resp['nombre']         = $item->descripcion;
                $resp['idUnidadMedida'] = $item->unidadMedida->id;
                $resp['unidadMedida']   = $item->unidadMedida->descripcion;
                $resp['idTipoProducto'] = $item->tipo->id;
                $resp['tipo']           = $item->tipo->descripcion;
                $resp['precio']         = $item->precio;
                $resp['saldo']          = null;
                
                return $resp;
            })->toArray();
        }

        
        return $productos;
    }
}