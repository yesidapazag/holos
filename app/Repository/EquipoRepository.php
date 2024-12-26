<?php

namespace App\Repository;

use App\Models\Equipo;
use Illuminate\Database\Eloquent\Collection;

class EquipoRepository{
    protected Equipo $model;
    protected $saldo;

    public function __construct(Equipo $equipo)
    {
        $this->model = $equipo;
    }

    function buscarEquipoPorServicio($servicio, $buscar) : Collection {
        $equipos = $this->model::with('ambiente','servicio','tipoEquipo')
                            ->when(!empty($buscar), function($q) use ($buscar){
                                $q->search($buscar);
                            })
                            ->where('idServicio', $servicio)
                            ->get();
        return $equipos;
    }
    function searchProduct($servicio, $search) : Collection {
        return $this->model::when(!empty($search), function($q) use ($search){
                                $q->search($search);
                            })
                            ->where('idServicio', $servicio)
                            ->with('unidadMedida','tipo')
                            ->get();
    }
}