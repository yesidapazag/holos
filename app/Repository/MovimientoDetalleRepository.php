<?php
namespace App\Repository;

use App\Models\MovimientoDetalle;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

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
        return $this->model->with(['producto','unidadMedida','tipoProducto'])->find($id);
    }
    function deleteByIdMovimiento(int $id) : void {
        $this->model->where('idMovimiento', $id)->delete();
    }
    function deleteById(int $id) : void {
        $this->model->where('id', $id)->delete();
    }
    function getRemovedItemsFromForm($idMovimiento, $idsDetalle) : array {
        return $this->model->where('idMovimiento', $idMovimiento)
        ->whereNotIn('id', $idsDetalle)->get()->toArray();
    }
    
    function getKardex($idAlmacen, $idProducto, $from, $to) : EloquentCollection {
        return $this->model
        ->with('movimiento.origen', 'movimiento.destino','movimiento.tipo','producto')
        ->whereHas('movimiento', function($q) use ($from, $to, $idAlmacen){
            $q->whereBetween('created_at', [$from, $to])
                ->whereNull('deleted_at')
                ->where(function($w) use ($idAlmacen) {
                    // Condición según el valor de tipoMov en la tabla
                    $w->where(function($q) use ($idAlmacen) {
                        $q->where('tipoMov', 'S')->where('idAlmacenOrigen', $idAlmacen);
                    })
                    ->orWhere(function($q) use ($idAlmacen) {
                        $q->where('tipoMov', 'E')->where('idAlmacenDestino', $idAlmacen);
                    });
                });
        })->where('idProducto', $idProducto)->get();
    }
    
    function getTotalesByAlmacenLimitDates(int $idAlmacen, $from, $to){
        return DB::table('movimiento_detalle')
        ->join('movimiento', 'movimiento_detalle.idMovimiento', '=', 'movimiento.id')
        ->where('movimiento.created_at', '<=',$from)
        ->whereNull('movimiento.deleted_at')
        ->where(function($q) use ($idAlmacen){
            $q->where('movimiento.idAlmacenOrigen', $idAlmacen)->orWhere('movimiento.idAlmacenDestino', $idAlmacen);
        })
        ->selectRaw('
            SUM(CASE WHEN movimiento.tipoMov = "S" THEN movimiento_detalle.cantidad ELSE 0 END) AS totalSalidas,
            SUM(CASE WHEN movimiento.tipoMov = "E" THEN movimiento_detalle.cantidad ELSE 0 END) AS totalIngresos
        ')
        ->first();
    }
}