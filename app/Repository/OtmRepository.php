<?php

namespace App\Repository;

use App\Models\OtmRegistro;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OtmRepository{
    protected $model;

    public function __construct(OtmRegistro $otm)
    {
        $this->model = $otm;
    }
    function getOtmPagination($esJefeServicio, $esAdmin, $employeeId, $filServicioId, $search, $from, $to) : LengthAwarePaginator {
        return $this->model::when(!$esJefeServicio && !$esAdmin, function($q) use ($employeeId){
                                $q->where('idRegistra', $employeeId);
                            })
                            ->when(!empty($filServicioId), function($q) use ($filServicioId){
                                $q->where('idServAtiende', $filServicioId);
                            })
                            ->when(!empty($search), function($q) use ($search){
                                $q->where(function($qq) use ($search){
                                    $qq->where('numero', $search)
                                        ->orWhereHas('equipo', function($e) use ($search){
                                            $e->where('denominacion', 'like', '%'.$search.'%');
                                        })
                                        ->orWhereHas('registra', function($e) use ($search){
                                            $e->where(DB::raw("CONCAT(apellidoPaterno, ' ', apellidoMaterno, ' ', nombres)"), 'like', '%'.$search.'%');
                                        });
                                });
                            })
                            ->with('ticket')
                            ->whereBetween('fecha',[$from, $to])
                            ->orderBy('id', 'desc')
                            ->paginate(10);
    }

    function findById($id) : OtmRegistro | null {
        return $this->model->with('manoObra','trabajoRealizado','productos.producto.conversiones')->find($id);
    }
    function createModelInstance() : OtmRegistro{
        return new OtmRegistro();
    }
}