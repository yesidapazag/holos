<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Service\EmpleadoService;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    protected $empleadoService;

    public function __construct(EmpleadoService $empleado){
        $this->empleadoService = $empleado;
    }

    function buscarEmpleado(Request $request) {
        $buscar = $request->get('search');

        return response()->json([
            'results' => $this->empleadoService->buscarEmpleado($buscar)
        ]);
    }
    function empleadosOtm() : array {
        return $this->empleadoService->empleadosOtm();
    }
}
