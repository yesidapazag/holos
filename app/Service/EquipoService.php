<?php

namespace App\Service;

use App\Repository\EquipoRepository;
use Illuminate\Database\Eloquent\Collection;

class EquipoService{

    protected EquipoRepository $equipoRepository;

    public function __construct(EquipoRepository $equipo)
    {
        $this->equipoRepository = $equipo;
    }

    function buscarEquipoServicio($servicio, $buscar) : array {
        $equipos = $this->equipoRepository->buscarEquipoPorServicio($servicio, $buscar);
        return [
            'total_count' => $equipos->count(),
            'items' => $equipos->map(function($item){
                $resp['id']             = $item->id;
                $resp['text']           = $item->codPatrimonial.' | '.$item->denominacion;
                $resp['marca']          = $item->marca;
                $resp['denominacion']   = $item->denominacion;
                $resp['modelo']         = $item->modelo;
                $resp['serie']          = $item->serie;
                $resp['codPatrimonial'] = $item->codPatrimonial;
                $resp['ambiente']       = $item->ambiente ? $item->ambiente->descripcion : '';
                $resp['ubicacion']      = $item->ubicFisica;
                $resp['servicio']       = $item->servicio ? $item->servicio->descripcion : '';
                $resp['tipoEquipo']     = $item->tipoEquipo ? $item->tipoEquipo->descripcion : '';
                return $resp;
            })
        ];
    }
}