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
    function getLastByNumber(string $type) : Movimiento | null {
        return $this->model::where('tipoMov', $type)->orderBy('numero', 'desc')->first();
    }
    function getPaginate(string $type) {
        return $this->model->withTrashed()->where('tipoMov', $type)->orderBy('id', 'desc')->paginate(10);
    }
}