<?php

namespace App\Service;

use App\Events\AuditLog;
use App\Repository\EquipoRepository;
use App\Repository\UpsRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;

class UpsService{

    protected UpsRepository $upsRepository;

    public function __construct(UpsRepository $ups)
    {
        $this->upsRepository = $ups;
    }

    function findById(int $id){
        return $this->upsRepository->findById($id);
    }
    function getInstance(){
        return $this->upsRepository->getInstance();
    }
    function store($ups) : array{
        DB::beginTransaction();
        try {
            if(!is_null($ups->id) && $ups->id != ""){
                $message = "Actualizado con exito";
                $logAction = 'U';
                $logMessage = 'Actualiza ups: '.$ups->descripcion;
            }else{
                $message = "Registrado con exito";
                $logAction = 'C';
                $logMessage = 'Registra ups: '.$ups->descripcion;
            }
            $ups->save();

            $resp["type"] = 'success';
            $resp["message"] = $message;
            AuditLog::dispatch('configuracion_ups', $ups->id, $logAction, $logMessage);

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
            $ups = $this->upsRepository->findById($id);

            if(is_null($ups)){
                $resp["type"] = 'error';
                $resp["message"] = 'No encontrado';
            }else{
                AuditLog::dispatch('configuracion_ups', $ups->id, 'D', 'Elimina ups: '.$ups->descripcion);
                $this->upsRepository->delete($ups);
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
    function getPaginateData(string $search){
        $ups = $this->upsRepository->getPaginate($search);
        return $ups;
    }
    
}