<?php

namespace App\Repository;

use App\Models\Ups;
use Illuminate\Pagination\LengthAwarePaginator;

class UpsRepository{
    protected $model;

    public function __construct(Ups $ups)
    {
        $this->model = $ups;
    }
    function findById(int $id) : Ups | null {
        return $this->model->find($id);
    }
    function getInstance() : Ups {
        return new Ups();
    }
    function delete(Ups $ups) : void {
        $ups->delete();
    }
    function getPaginate(string $search) : LengthAwarePaginator {
        $ups = $this->model::when(!empty($search), function($q) use ($search){
                                        $q->where('descripcion', 'like', '%'.$search.'%');
                                    })
                                    ->orderBy('descripcion')
                                    ->paginate(10);
        return $ups;
    }
}