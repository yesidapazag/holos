<?php

namespace App\Service;

use App\Events\AuditLog;
use App\Models\Movimiento;
use App\Repository\AlmacenRepository;
use App\Repository\EmpleadoRepository;
use App\Repository\MovimientoDetalleRepository;
use App\Repository\MovimientoRepository;
use App\Repository\SaldoRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MovimientoService
{
    private MovimientoRepository $repository;
    private EmpleadoRepository $empleadoRepository;
    private MovimientoDetalleRepository $movimientoDetalleRepository;
    private SaldoRepository $saldoRepository;
    private AlmacenRepository $almacenRepository;
    private $currentEmployee;

    public function __construct(
        MovimientoRepository $repository, 
        EmpleadoRepository $empleadoRepository,
        MovimientoDetalleRepository $movimientoDetalleRepository,
        SaldoRepository $saldoRepository,
        AlmacenRepository $almacenRepository
    ){
        $this->repository = $repository;
        $this->empleadoRepository = $empleadoRepository;
        $this->movimientoDetalleRepository = $movimientoDetalleRepository;
        $this->saldoRepository = $saldoRepository;
        $this->almacenRepository = $almacenRepository;
        $this->currentEmployee = $this->empleadoRepository->findByUserId(Auth()->user()->id);
    }
    function getInstance() : Movimiento {
        return $this->repository->getInstance();
    }
    function getById(int $id) : Movimiento | null {
        return $this->repository->getById($id);
    }
    function getDetallesById(int $id) : array {
        return $this->movimientoDetalleRepository->getDetallesByIdMovimiento($id)->map(function($item){
            $resp['id']             = $item->id;
            $resp['idMovimiento']   = $item->idMovimiento;
            $resp['idProducto']     = $item->idProducto;
            $resp['nombre']         = $item->producto->descripcion;
            $resp['codigo']         = $item->producto->codigo;
            $resp['tipo']           = $item->tipoProducto->descripcion;
            $resp['idTipoProducto'] = $item->idTipoProducto;
            $resp['idUnidadMedida'] = $item->idUnidadMedida;
            $resp['unidadMedida']   = $item->unidadMedida->descripcion;
            $resp['marca']          = $item->marca;
            $resp['cantidad']       = $item->cantidad;
            $resp['precio']         = $item->precio;
            $resp['total']          = $item->total;
            $resp['item']           = $item->item;
            $resp['saldo']          = null;

            return $resp;
        })->toArray();
    }
    function getNext(string $type) : int {
        $last = $this->repository->getLastByNumber($type);
        if(!is_null($last))
            return ($last->numero + 1);
        return 1;
    }
    /* function enStock(Movimiento $movimiento, array $item, $initialiIdMovimiento) : void {
        $idAlmacen = $movimiento->tipoMov == 'S' ? $movimiento->idAlmacenOrigen : $movimiento->idAlmacenDestino;
        $stock = $this->saldoRepository->getSaldo($idAlmacen, $item['idProducto']);
        //si existe el producto en el almacen se actualiza la cantidad
        if(!is_null($stock)){
            if($movimiento->tipoMov == 'S'){
                $cantidad = $stock->cantidad - $item['cantidad'];
            }else{
                $cantidad = $stock->cantidad + $item['cantidad'];
            }
            $stock->cantidad = $cantidad;
            $stock->save();
        }else{//si no existe el producto en el almacen se registra el producto
            $this->saldoRepository->create([
                'idAlmacen'         => $idAlmacen, 
                'idProducto'        => $item['idProducto'],
                'idUnidadMedida'    => $item['idUnidadMedida'],
                'idTipoProducto'    => $item['idTipoProducto'],
                'marca'             => $item['marca'],
                'precio'            => $item['precio'],
                'cantidad'          => $item['cantidad'],
            ]);
        }
        //cuando el movimiento es distribucion se debe restar la cantidad del almacen origen 
        // y sumarlo en el almacen destino
        $almacenDestino = $this->almacenRepository->findById($movimiento->idAlmacenDestino);
        if($movimiento->tipoMov == 'S' && $movimiento->idTipoMovimiento == 2 && $almacenDestino->saldos == 1){ //tambien se valida que el almacen destino maneje saldos
            $stock2 = $this->saldoRepository->getSaldo($movimiento->idAlmacenDestino, $item['idProducto']);
            if(!is_null($stock2)){
                $stock2->cantidad = $stock2->cantidad + $item['cantidad'];
                $stock2->save();
            }else{
                $this->saldoRepository->create([
                    'idAlmacen'         => $movimiento->idAlmacenDestino, 
                    'idProducto'        => $item['idProducto'],
                    'idUnidadMedida'    => $item['idUnidadMedida'],
                    'idTipoProducto'    => $item['idTipoProducto'],
                    'marca'             => $item['marca'],
                    'precio'            => $item['precio'],
                    'cantidad'          => $item['cantidad'],
                ]);
            }
        }
    } */
   function enStock(int $idAlmacen, array $item, string $tipoMov, float $cantidad) : void {
        $where = [
            'idAlmacen' => $idAlmacen,
            'idProducto' => $item['idProducto']
        ];
        $data = [
            'idUnidadMedida'    => $item['idUnidadMedida'],
            'idTipoProducto'    => $item['idTipoProducto'],
            'marca'             => $item['marca'],
            'precio'            => $item['precio'],
            'cantidad'          => $tipoMov == 'S' ? DB::raw('cantidad - '.$cantidad) : DB::raw('cantidad + '.$cantidad)
        ];
        $this->saldoRepository->updateOrCreate($where, $data);
   }
    function storeDetalles(Movimiento $movimiento, array $detalles, int | null $initialiIdMovimiento) : void {

        if(!is_null($initialiIdMovimiento)){
            $removedItems = $this->movimientoDetalleRepository->getRemovedItemsFromForm($movimiento->id, collect($detalles)->pluck('id')->filter()->toArray());
            $this->removeItemsForStock($movimiento, $removedItems, true);
        }

        foreach ($detalles as $i => $value) {
            $item = [
                'idMovimiento'      => $movimiento->id,
                'idProducto'        => $value['idProducto'],
                'idUnidadMedida'    => $value['idUnidadMedida'],
                'idTipoProducto'    => $value['idTipoProducto'],
                'marca'             => $value['marca'],
                'cantidad'          => $value['cantidad'],
                'precio'            => $value['precio'],
                'total'             => $value['total'],
                'item'              => ($i + 1)
            ];
            
            if(empty($value['id'])){
                $idAlmacen = $movimiento->tipoMov == 'S' ? $movimiento->idAlmacenOrigen : $movimiento->idAlmacenDestino;
                $this->enStock($idAlmacen, $value, $movimiento->tipoMov, $value['cantidad']);
                //si el movimiento es distribucion y este movimiento solo esta habilitado para salidas
                /* if($movimiento->idTipoMovimiento == 2){
                    $almacenDestino = $this->almacenRepository->findById($movimiento->idAlmacenDestino);
                    if($almacenDestino->saldos == 1){ //si el almacen destino maneja saldos
                        $this->enStock($almacenDestino->id, $value, 'E', $value['cantidad']);            
                    }
                } */
                
            }else{
                $itemRegistrado = $this->movimientoDetalleRepository->getById($value['id']);
                $cantidad = abs($value['cantidad'] - $itemRegistrado->cantidad);

                if($cantidad != 0){
                    $tipoMov = $movimiento->tipoMov;
                    if($itemRegistrado->cantidad > $value['cantidad']){
                        $tipoMov = $tipoMov == 'S' ? 'E' : 'S';
                    }
                    $idAlmacen = $movimiento->tipoMov == 'S' ? $movimiento->idAlmacenOrigen : $movimiento->idAlmacenDestino;
                    $this->enStock($idAlmacen, $value, $tipoMov, $cantidad);
                    //si el movimiento es distribucion y este movimiento solo esta habilitado para salidas
                    /* if($movimiento->idTipoMovimiento == 2){
                        $almacenDestino = $this->almacenRepository->findById($movimiento->idAlmacenDestino);
                        if($almacenDestino->saldos == 1){ //si el almacen destino maneja saldos
                            $this->enStock($almacenDestino->id, $value, ($tipoMov == 'E' ? 'S' : 'E'), $cantidad);            
                        }
                    } */
                }

            }

            $whereUpdate = ['id' => ($value['id'] == '' ? null : $value['id'])];
            $this->movimientoDetalleRepository->updateOrCreate($whereUpdate, $item);
        }
    }
    function store(Movimiento $movimiento, array $detalles) : array {
        DB::beginTransaction();

        try {
            $initialiIdMovimiento = null;
            if(!is_null($movimiento->id) && $movimiento->id != ""){
                $message = "Actualizado con exito";
                $logAction = 'U';
                $logMessage = 'Actualiza movimiento '.$movimiento->numero;
                $initialiIdMovimiento = $movimiento->id;
                $movimiento->idModifica = $this->currentEmployee->id;
            }else{
                $message = "Registrado con exito";
                $logAction = 'C';
                /* $movimiento->idOtm = null; */
                $movimiento->idRegistra = $this->currentEmployee->id;
                $movimiento->numero = $this->getNext($movimiento->tipoMov);
                $logMessage = 'Registra movimiento '.$movimiento->numero;
            }

            $movimiento->observaciones = $movimiento->observaciones ?? '';
            $movimiento->total = collect($detalles)->sum('total');
            $movimiento->save();

            AuditLog::dispatch('almacen_movimiento', $movimiento->id, $logAction, $logMessage);

            $this->storeDetalles($movimiento, $detalles, $initialiIdMovimiento);

            //si el movimiento es una distribucion
            if($movimiento->idTipoMovimiento == 2){
                //si la distribucion es un registro
                if(is_null($initialiIdMovimiento)){
                    $movimientoEspejo = $this->repository->create([
                        'numero'            => $this->getNext('E'),
                        'fecha'             => $movimiento->fecha,
                        'nroRegistro'       => $movimiento->nroRegistro,
                        'proveedorRuc'      => $movimiento->proveedorRuc,
                        'proveedorDesc'     => $movimiento->proveedorDesc,
                        'idTipoMovimiento'  => 6, //es el tipo de movimiento pero para ingreso
                        'tipoMov'           => 'E',
                        'idAlmacenOrigen'   => $movimiento->idAlmacenOrigen,
                        'idAlmacenDestino'  => $movimiento->idAlmacenDestino,
                        'observaciones'     => $movimiento->observaciones,
                        'total'             => $movimiento->total,
                        'idOtm'             => $movimiento->idOtm,
                        'idRegistra'        => $movimiento->idRegistra,
                        'idEmpleado'        => $movimiento->idEmpleado,
                    ]);
    
                    $this->storeDetalles($movimientoEspejo, $detalles, $initialiIdMovimiento);
                }else{//si la distribucion es una actualizacion
                    $movimientoEspejo = $this->repository->getMovimientoEspejo($movimiento->created_at, $movimiento->idRegistra, $movimiento->idAlmacenOrigen, 
                                                                                $movimiento->idAlmacenDestino, $movimiento->id);
                    if(!is_null($movimientoEspejo)){
                        $movimientoEspejo->observaciones = $movimiento->observaciones;
                        $movimientoEspejo->idEmpleado = $movimiento->idEmpleado;
                        $movimientoEspejo->total = $movimiento->total;
                        $movimientoEspejo->save();

                        $detallesEspejo = array_map(function($item) {
                            $item['id'] = null;
                            return $item;
                        }, $detalles);
                        
                        $this->storeDetalles($movimientoEspejo, $detallesEspejo, $movimientoEspejo->id);
                    }
                }
            }
            

            $resp["type"] = 'success';
            $resp["message"] = $message;
            $resp['idMovimiento'] = $movimiento->id;

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $resp["type"] = 'error';
            $resp["message"] = 'No se pudo guardar los datos'. $e->getMessage();
        }
        return $resp;
    }
    function removeItemsForStock(Movimiento $movimiento, array $detalles, bool $delete = false) : void {
        foreach ($detalles as $item) {
            $idAlmacen = $movimiento->tipoMov == 'S' ? $movimiento->idAlmacenOrigen : $movimiento->idAlmacenDestino;
            $tipoMov = $movimiento->tipoMov == 'E' ? 'S' : 'E';
            $this->enStock($idAlmacen, $item, $tipoMov, $item['cantidad']);
            if($delete) $this->movimientoDetalleRepository->deleteById($item['id']);
            //si el movimiento es distribucion y este movimiento solo esta habilitado para salidas
            /* if($movimiento->idTipoMovimiento == 2){
                $almacenDestino = $this->almacenRepository->findById($movimiento->idAlmacenDestino);
                if($almacenDestino->saldos == 1){ //si el almacen destino maneja saldos
                    $this->enStock($almacenDestino->id, $item, ($tipoMov == 'E' ? 'S' : 'E'), $item['cantidad']);
                }
            } */
        }
    }
    function delete($id) : array {
        DB::beginTransaction();

        try {
            $movimiento = $this->repository->getById($id);

            if(is_null($movimiento)){
                $resp["type"] = 'error';
                $resp["message"] = 'No encontrado';
            }else{
                $detalles = $this->movimientoDetalleRepository->getDetallesByIdMovimiento($id)->toArray();
                $this->removeItemsForStock($movimiento, $detalles);

                //si el movimiento es distribucion
                if($movimiento->idTipoMovimiento == 2){
                    $movimientoEspejo = $this->repository->getMovimientoEspejo($movimiento->created_at, $movimiento->idRegistra, $movimiento->idAlmacenOrigen, 
                                                                                    $movimiento->idAlmacenDestino, $movimiento->id);
                    if(!is_null($movimientoEspejo)){
                        $movimientoEspejo->idAnula = $this->currentEmployee->id;
                        $movimientoEspejo->deleted_at = now();
                        $movimientoEspejo->save();

                        $detallesEspejo = $this->movimientoDetalleRepository->getDetallesByIdMovimiento($movimientoEspejo->id)->toArray();
                        
                        $this->removeItemsForStock($movimientoEspejo, $detallesEspejo);
                    }
                }

                //$this->movimientoDetalleRepository->deleteByIdMovimiento($id);
                $movimiento->idAnula = $this->currentEmployee->id;
                $movimiento->deleted_at = now();
                $movimiento->save();

                AuditLog::dispatch('almacen_movimiento', $movimiento->id, 'D', 'Anula movimiento '.$movimiento->numero);

                $resp["type"] = 'success';
                $resp["message"] = 'Eliminado con exito';
            }
            DB::commit();

        } catch (\Exception $e) {
            DB::rollback();
            $resp["type"] = 'error';
            $resp["message"] = 'No se pudo eliminar';
        }
        return $resp;
    }
    function getPaginate(string $type, $from, $to, $idAlmacen){
        $user = $this->empleadoRepository->findByIdWith($this->currentEmployee->id, ['user'])->user;

        $esAdmin = $user->hasRole('Administrador');
        
        return $this->repository->getPaginate($type, $from, $to, $idAlmacen, $esAdmin, $esAdmin);
    }
    function kardex($idAlmacen, $idProducto, $from, $to) : array {
        $movimientos = $this->movimientoDetalleRepository->getKardex($idAlmacen, $idProducto, $from, $to);
        
        $totales = $this->movimientoDetalleRepository->getTotalesByAlmacenLimitDates($idAlmacen, $from, $to);
        $totales->totalIngresos = $totales->totalIngresos ?? 0;
        $totales->totalSalidas = $totales->totalSalidas ?? 0;
        $resp = [];
        $saldo = $totales->totalIngresos - $totales->totalSalidas;
        foreach ($movimientos as $item) {
            $saldo += $item->movimiento->tipoMov == 'S' ? $item->cantidad * -1 : $item->cantidad;
            $resp[] = [
                'id' => $item->id,
                'fecha' => date('d/m/Y H:i', strtotime($item->movimiento->created_at)),
                'tipoMov' => $item->movimiento->tipoMov,
                'nroRegistro' => $item->movimiento->getNumberStr(),
                'salida' => $item->movimiento->tipoMov == 'S' ? $item->cantidad : '',
                'ingreso' => $item->movimiento->tipoMov == 'E' ? $item->cantidad : '',
                'saldo' => $saldo,
                'tipo' => $item->movimiento->tipo->descripcion,
                'origenDestino' => ($item->movimiento->origen->descripcion ?? '---').' / '.($item->movimiento->destino->descripcion ?? '---'),
                /* 'observaciones' => $item->observaciones,
                'idAlmacenOrigen' => $item->idAlmacenOrigen,
                'idAlmacenDestino' => $item->idAlmacenDestino,
                'idProducto' => $item->idProducto,
                'idUnidadMedida' => $item->idUnidadMedida,
                'idTipoProducto' => $item->idTipoProducto,
                'marca' => $item->marca,
                'precio' => $item->precio,
                'total' => $item->total,
                'item' => $item->item, */
            ];
        }
        return [
            'movimientos' => $resp,
            'totales' => $totales
        ];
    }
}