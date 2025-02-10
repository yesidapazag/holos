<?php
namespace App\Repository;

use App\Models\Movimiento;
use Illuminate\Support\Facades\DB;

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
        return $this->model->find($id);
    }
    public function create(array $item) : Movimiento {
        return $this->model->create($item);
    }
    function getLastByNumber(string $type) : Movimiento | null {
        return $this->model->where('tipoMov', $type)->orderBy('numero', 'desc')->first();
    }
    function getPaginate(string $type, $from, $to, $idAlmacen, $esAdmin) {
        $column = $type == 'E' ? 'idAlmacenDestino' : 'idAlmacenOrigen';
        return $this->model->withTrashed()
            ->when(!$esAdmin, function($q) use ($idAlmacen, $column){
                $q->where($column, $idAlmacen);
            })
            ->addSelect([
                'count_exist' => $this->model->select(DB::raw('count(*)'))
                    ->whereColumn(
                        [
                            'movimiento.created_at' => 'movi.created_at', 
                            'movimiento.total' => 'movi.total', 
                            'movimiento.idAlmacenOrigen' => 'movi.idAlmacenOrigen',
                            'movimiento.idAlmacenDestino' => 'movi.idAlmacenDestino'
                        ]
                    )
                    ->whereColumn('movimiento.id','<>','movi.id')
                    ->from('movimiento as movi')
                    ->limit(1)
            ])
            ->where('tipoMov', $type)->orderBy('id', 'desc')
            ->whereBetween('fecha',[$from, $to])
            ->paginate(10);
    }
    function getMovimientoEspejo($created_at, $idRegistra, $idAlmacenOrigen, $idAlmacenDestino, $idMovimiento) : Movimiento | null {
        return $this->model->where([
            'created_at' => $created_at,
            'idAlmacenOrigen' => $idAlmacenOrigen,
            'idAlmacenDestino' => $idAlmacenDestino,
            'idRegistra' => $idRegistra
        ])->where('id', '<>', $idMovimiento)->first();
    }
}