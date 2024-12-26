<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo;
use App\Service\EquipoService;
use Illuminate\Support\Facades\DB;

class EquipoController extends Controller
{
    private EquipoService $equipoService;

    public function __construct(EquipoService $equipoService)
    {
        $this->equipoService = $equipoService;
    }
    
    function buscarEquipoServicio( Request $request ) {

        $search = $request->get('q');
        $servicio = $request->get('s');

        $consulta = $this->equipoService->buscarEquipoServicio(servicio: $servicio, buscar: $search);

        return response()->json($consulta);
    }
}
