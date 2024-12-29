<?php

namespace App\Service;

use App\Repository\EmpleadoRepository;
use Illuminate\Database\Eloquent\Collection;

class EmpleadoService{

    protected $empleadoRepository;

    public function __construct(EmpleadoRepository $repository)
    {
        $this->empleadoRepository = $repository;
    }

    function buscarEmpleado(string $buscar) {
        $empleados = $this->empleadoRepository->buscarEmpleado($buscar);
        $empleados = $empleados->map(function($item){
                                $resp['id']             = $item->id;
                                $resp['text']           = $item->nombreCompleto();
                                $resp['nroDocumento']   = $item->nroDocumento;
                                $resp['codigo']         = $item->codigo;
                                $resp['departamento']   = $item->departamento?->descripcion;
                                $resp['servicio']       = $item->servicio?->descripcion;
                                $resp['cargo']          = $item->cargo?->descripcion;
                                $resp['profesion']      = $item->profesion?->descripcion;

                                return $resp;
                            });

        return $empleados;
    }
    function empleadosOtm() : array {
        $empleados = $this->empleadoRepository->empleadosOtm()->map(function($q){
                            return [
                                'id' => $q->id,
                                'text' => $q->apellidoPaterno.' '.$q->apellidoMaterno.', '.$q->nombres
                            ];
                        })->toArray();
        return $empleados;
    }
    function getCurrentEmployee(){
        return $this->findByCurrentUserId();
    }
    function findByCurrentUserId(){
        $userId = auth()->user()->id;
        return $this->empleadoRepository->findByUserId($userId);
    }
    function findByIdWith(int $id, array $with = []) {
        $employee = $this->empleadoRepository->findByIdWith(id: $id, with: $with);
        return $employee;
    }
    function findById($id) {
        return $this->empleadoRepository->findById($id);
    }
}