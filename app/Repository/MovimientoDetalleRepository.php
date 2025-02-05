<?php
namespace App\Repository;

use App\Models\MovimientoDetalle;
use Illuminate\Support\Collection;

class MovimientoDetalleRepository
{
    private MovimientoDetalle $model;

    public function __construct(MovimientoDetalle $model) {
        $this->model = $model;
    }
    
    public function updateOrCreate(array $where, array $item) : void {
        $this->model->updateOrCreate($where, $item);
    }
    function getDetallesByIdMovimiento($id) : Collection {
        return $this->model->where('idMovimiento', $id)->with(['producto','unidadMedida','tipoProducto'])->get();
    }
    function getById($id) : MovimientoDetalle | null {
        return $this->model->find($id)->with(['producto','unidadMedida','tipoProducto']);
    }
    function deleteRemovedItems($idMovimiento, $idsDetalle) : void {
        $this->model->where('idMovimiento', $idMovimiento)
        ->whereNotIn('id', $idsDetalle)->delete();
    }
}