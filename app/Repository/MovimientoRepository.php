<?php

namespace App\Repository;

use App\Models\Movimiento;

class MovimientoRepository
{
    private $model;

    public function __construct(Movimiento $model)
    {
        $this->model = $model;
    }
    public function getInstance(): Movimiento
    {
        return $this->model;
    }
    function getById(int $id) : Movimiento | null {
        return $this->model::find($id);
    }
}