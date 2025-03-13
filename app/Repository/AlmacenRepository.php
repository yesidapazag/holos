<?php

namespace App\Repository;

use App\Models\Almacen;
use \Illuminate\Database\Eloquent\Collection;

class AlmacenRepository{
    protected $model;

    public function __construct(Almacen $model){
        $this->model = $model;
    }

    public function getInstance(): Almacen{
        return $this->model;
    }
    public function findById(int $id): Almacen | null{
        return $this->model::find($id);
    }
    public function findByServicioId(int $id): Almacen | null{
        return $this->model::where("idServicio", $id)->first();
    }
    function listPaginate(string $search) {
        $almacenes = $this->model::when(!empty($search), function($q) use ($search){
            $q->where('descripcion', 'like', '%'.$search.'%');
        })
        ->orderBy('id','desc')
        ->paginate(10);
        return $almacenes;
    }
    function getAlmacenWithStockControl() : Collection {
        return $this->model::where(['saldos' => 1, 'esActivo' => 1])->orderBy('descripcion')->get();
    }
}