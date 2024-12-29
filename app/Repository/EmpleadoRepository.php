<?php

namespace App\Repository;

use App\Models\Empleado;
use Illuminate\Database\Eloquent\Collection;

class EmpleadoRepository{
    protected $model;

    public function __construct(Empleado $empleado)
    {
        $this->model = $empleado;
    }

    function buscarEmpleado(string $buscar) : Collection {
        $empleados = $this->model::when(!empty($buscar), function($q) use ($buscar){
                                    $q->search($buscar)->get();
                                })
                                ->with('departamento','profesion','servicio','cargo')
                                ->get();
        return $empleados;
    }
    function empleadosOtm() : Collection {
        //$serviciosOtm = Servicio::where('realizaOtm', 1)->pluck('id')->toArray();
        $empleados = $this->model::whereHas('servicio', function($q){
                                    $q->where('realizaOtm', 1);
                                })
                                ->orderBy('apellidoPaterno')
                                ->orderBy('apellidoMaterno')
                                ->orderBy('nombres')
                                ->get();
        return $empleados;
    }
    function findByUserId(int $userId) : Empleado | null {
        return $this->model->where('userId', $userId)->first();
    }
    function findByIdWith(int $id, array $with) : Empleado | null {
        return $this->model->when(!empty($with), function($q) use ($with){
            $q->with($with);
        })->find($id);
    }
    function findById($id) : Empleado | null {
        return $this->model::find($id);
    }
}