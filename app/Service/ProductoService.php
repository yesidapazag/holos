<?php

namespace App\Service;

use App\Models\Producto;
use App\Repository\AlmacenRepository;
use App\Repository\ProductoRepository;
use Illuminate\Database\Eloquent\Collection;

class ProductoService{

    protected ProductoRepository $productoRepository;
    protected AlmacenRepository $almacenRepository;

    public function __construct(ProductoRepository $repository, AlmacenRepository $almacenRepository)
    {
        $this->productoRepository = $repository;
        $this->almacenRepository = $almacenRepository;
    }
    function getProductById(int $id) : Producto | null {
        return $this->productoRepository->findById($id);
    }

    function buscarProducto($servicio, $buscar) : array {

        $almacen = $this->almacenRepository->findByServicioId($servicio);
        $productos = $this->productoRepository->buscarProductoFromSaldo($buscar, $almacen->id);
        
        $productos = $productos->map(function($item){
                                $resp['id']             = $item->producto->id;
                                $resp['text']           = '('.$item->producto->codigo.') '.$item->producto->descripcion;
                                $resp['marca']          = $item->marca;
                                $resp['codigo']         = $item->producto->codigo;
                                $resp['nombre']         = $item->producto->descripcion;
                                $resp['idUnidadMedida'] = $item->unidadMedida->id;
                                $resp['unidadMedida']   = $item->unidadMedida->descripcion;
                                $resp['idTipo']         = $item->tipoProducto->id;
                                $resp['esConsumible']   = $item->tipoProducto->esConsumible;
                                $resp['tipo']           = $item->tipoProducto->descripcion;
                                $resp['precio']         = $item->precio;
                                $resp['saldo']          = $item->cantidad;
                                $resp['conversiones']   = $item->producto->conversiones->toArray();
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
    function searchProducto($buscar, string $type = "", int | null $idAlmacen = null) : array {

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
            $productos = $this->productoRepository->searchProduct($buscar);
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