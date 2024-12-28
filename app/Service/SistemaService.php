<?php

namespace App\Service;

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
            }else{
                $message = "Registrado con exito";
            }
            $sistema->save();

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
    function delete(int $id) : array {
        DB::beginTransaction();

        try {
            $sistema = $this->sistemaRepository->findById($id);

            if(is_null($sistema)){
                $resp["type"] = 'error';
                $resp["message"] = 'No encontrado';
            }else{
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
    function getPaginateData(string $search, int $idServicio){
        $sistemas = $this->sistemaRepository->getPaginate($search, $idServicio);
        return $sistemas;
    }
    
}