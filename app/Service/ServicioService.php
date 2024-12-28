<?php

namespace App\Service;

use App\Repository\ServicioRepository;
use Illuminate\Support\Facades\DB;

class ServicioService{

    protected ServicioRepository $servicioRepository;

    public function __construct(ServicioRepository $servicio)
    {
        $this->servicioRepository = $servicio;
    }

    function findById(int $id){
        return $this->servicioRepository->findById($id);
    }
    function getInstance(){
        return $this->servicioRepository->getInstance();
    }
    function getIdsServicesOtm() : array {
        return $this->servicioRepository->getIdsServicesOtm()->toArray();
    }
    
}