<?php

namespace App\Repository;

use App\Models\Sistema;
use Illuminate\Pagination\LengthAwarePaginator;

class SistemaRepository{
    protected $model;

    public function __construct(Sistema $sistema)
    {
        $this->model = $sistema;
    }
    function findById(int $id) : Sistema | null {
        return $this->model->find($id);
    }
    function getInstance() : Sistema {
        return new Sistema();
    }
    function delete(Sistema $sistema) : void {
        $sistema->delete();
    }
    function getPaginate(string $search, int $idServicio) : LengthAwarePaginator {
        $sistemas = $this->model::when(!empty($search), function($q) use ($search){
                                        $q->where('descripcion', 'like', '%'.$search.'%');
                                    })
                                    ->when(!empty($idServicio), function($q) use ($idServicio){
                                        $q->where('idServicio', $idServicio);
                                    })
                                    ->orderBy('descripcion')
                                    ->paginate(10);
        return $sistemas;
    }
}