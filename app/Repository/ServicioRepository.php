<?php

namespace App\Repository;

use App\Models\Servicio;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ServicioRepository{
    protected $model;

    public function __construct(Servicio $servicio)
    {
        $this->model = $servicio;
    }
    function findById(int $id) : Servicio | null {
        return $this->model->find($id);
    }
    function getInstance() : Servicio {
        return new Servicio();
    }
    function delete(Servicio $servicio) : void {
        $servicio->delete();
    }
    function getIdsServicesOtm() : Collection {
        return $this->model::where('realizaOtm', 1)->pluck('id');
    }
}