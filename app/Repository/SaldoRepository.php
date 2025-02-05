<?php

namespace App\Repository;

use App\Models\Saldo;

class SaldoRepository{
    private Saldo $model;

    public function __construct(Saldo $model)
    {
        $this->model = $model;
    }
    function getSaldo($idAlmacen, $idProducto) : Saldo | null {
        return $this->model->where(['idAlmacen' => $idAlmacen, 'idProducto' => $idProducto])->first();
    }
    function updateOrCreate($where, $data) : void {
        $this->model->updateOrCreate($where, $data);
    }
    function create($item) : void {
        $this->model->create($item);
    }
    function update($where, $item) : void {
        $this->model->where($where)->update($item);
    }
}