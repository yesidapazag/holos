<?php

namespace App\Service;

use App\Models\Almacen;
use App\Repository\AlmacenRepository;
use App\Repository\EmpleadoRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AlmacenService{
    private $almacenRepository;
    private $empleadoRepository;

    public function __construct(AlmacenRepository $repository, EmpleadoRepository $empleadoRepository){
        $this->almacenRepository = $repository;
        $this->empleadoRepository = $empleadoRepository;
    }

    public function getIntance(){
        return $this->almacenRepository->getInstance();
    }
    public function findById(int $id){
        return $this->almacenRepository->findById($id);
    }
    function listPaginate(string $search){
        return $this->almacenRepository->listPaginate($search);
    }
    function store(Almacen $almacen) : array {
        DB::beginTransaction();

        try {

            if(!is_null($almacen->id) && $almacen->id != ""){
                $message = "Actualizado con exito";
            }else{
                $message = "Registrado con exito";
            }

            $almacen->idServicio = $almacen->idServicio != '' ? $almacen->idServicio : null;
            $almacen->esActivo = $almacen->esActivo ? 1 : 0;
            $almacen->saldos = $almacen->saldos === true ? 1 : 0;
            $almacen->save();

            $resp["type"] = 'success';
            $resp["message"] = $message;

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $resp["type"] = 'error';
            $resp["message"] = 'No se pudo guardar los datos'. $e->getMessage();
        }
        return $resp;
    }
    function delete($id) : array {
        DB::beginTransaction();

        try {
            $almacen = $this->almacenRepository->findById($id);

            if(is_null($almacen)){
                $resp["type"] = 'error';
                $resp["message"] = 'No encontrado';
            }else{
                $almacen->delete();
                $resp["type"] = 'success';
                $resp["message"] = 'Eliminado con exito';
            }
            DB::commit();

        } catch (\Exception $e) {
            DB::rollback();
            $resp["type"] = 'error';
            $resp["message"] = 'No se pudo eliminar';
        }
        return $resp;
    }
    public function getAlmacenesForEmployee() : array {

        $employee = $this->empleadoRepository->findByUserId(Auth()->user()->id);
        $ids = $employee->almacenes->pluck('id')->toArray();

        $almacenes = $this->almacenRepository->getAlmacenWithStockControl();
        
        if(!$employee->user->hasRole('Administrador')){
            $almacenes = $almacenes->filter(function($item) use ($ids){
                return in_array($item->id, $ids);
            });
        }

        $resp = [];
        foreach ($almacenes as $almacen)
            $resp[$almacen->id] = $almacen->descripcion;
        return $resp;
    }
    function getAlmacenWithStockControl() : array {
        $almacenes = $this->almacenRepository->getAlmacenWithStockControl();
        
        $resp = [];
        foreach ($almacenes as $almacen)
            $resp[$almacen->id] = $almacen->descripcion;
        return $resp;
    }
}