<?php

namespace App\Http\Controllers;

use App\Service\ProductoService;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    protected $productoService;

    public function __construct(ProductoService $producto){
        $this->productoService = $producto;
    }
    
    function buscarProducto(Request $request) {
        $buscar = $request->get('q');
        $servicio = $request->get('s');

        $productos = $this->productoService->buscarProducto($servicio, $buscar);

        return response()->json([
            'total_count' => count($productos),
            'items' => $productos
        ]);
    }
    function searchProducto(Request $request) {
        $buscar = $request->get('q');
        $tipo = $request->get('t') ?? "";
        $idAlmacen = $request->get('a') ?? null;
        
        $productos = $this->productoService->searchProducto($buscar, $tipo, $idAlmacen);

        return response()->json([
            'total_count' => count($productos),
            'items' => $productos
        ]);
    }
}
