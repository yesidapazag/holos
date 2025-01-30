<?php

namespace App\Service;

use App\Models\Movimiento;
use App\Repository\MovimientoRepository;

class MovimientoService
{
    private MovimientoRepository $repository;

    public function __construct(MovimientoRepository $repository)
    {
        $this->repository = $repository;
    }
    function getInstance() : Movimiento {
        return $this->repository->getInstance();
    }
    function getById(int $id) : Movimiento | null {
        return $this->repository->getById($id);
    }
}