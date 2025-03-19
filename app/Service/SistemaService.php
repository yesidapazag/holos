<?php

namespace App\Service;

use App\Events\AuditLog;
use App\Repository\SistemaRepository;
use Illuminate\Support\Facades\DB;

class SistemaService{

    protected SistemaRepository $sistemaRepository;

    public function __construct(SistemaRepository $sistema)
    {
        $this->sistemaRepository = $sistema;
    }

    function findById(int $id){
        return $this->sistemaRepository->findById($id);
    }
    function getInstance(){
        return $this->sistemaRepository->getInstance();
    }
    function store($sistema) : array{
        DB::beginTransaction();
        try {
            if(!is_null($sistema->id) && $sistema->id != ""){
                $message = "Actualizado con exito";
                $logAction = 'U';
                $logMessage = 'Actualiza sistema(otm): '.$sistema->descripcion;
            }else{
                $message = "Registrado con exito";
                $logAction = 'C';
                $logMessage = 'Registra sistema(otm): '.$sistema->descripcion;
            }
            $sistema->save();

            $resp["type"] = 'success';
            $resp["message"] = $message;
            AuditLog::dispatch('configuracion_sistema_otm', $sistema->id, $logAction, $logMessage);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $resp["type"] = 'error';
            $resp["message"] = 'No se pudo guardar los datos'. $e->getMessage();
        }

        return $resp;
    }
    function delete(int $id) : array {
        DB::beginTransaction();

        try {
            $sistema = $this->sistemaRepository->findById($id);

            if(is_null($sistema)){
                $resp["type"] = 'error';
                $resp["message"] = 'No encontrado';
            }else{
                AuditLog::dispatch('configuracion_sistema_otm', $sistema->id, 'D', 'Elimina sistema (otm): '.$sistema->descripcion);
                $this->sistemaRepository->delete($sistema);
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
    function getPaginateData($search, $idServicio){
        $sistemas = $this->sistemaRepository->getPaginate($search, $idServicio);
        return $sistemas;
    }
    
}