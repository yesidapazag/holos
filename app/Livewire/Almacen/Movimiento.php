<?php

namespace App\Livewire\Almacen;

use App\Models\Movimiento as ModelsMovimiento;
use App\Service\AlmacenService;
use App\Service\MovimientoService;
use Livewire\Component;

class Movimiento extends Component
{
    public string $type;
    public string $pageTitle, $modalTitle;
    public array $crud, $tiposMovimiento, $origenes, $destinos, $detalles;
    public bool $toggleOrigen, $toggleDestino;
    public ModelsMovimiento $movimiento;
    

    //inyecciones
    private MovimientoService $service;
    private AlmacenService $almacenService;
    function boot(MovimientoService $service, AlmacenService $almacenService) : void {
        $this->service = $service;
        $this->almacenService = $almacenService;
    }

    function mount(string $type, $crud) : void {
        $this->crud = $crud;
        $this->type = $type;
        $this->pageTitle = $type === 'E' ? 'Entradas' : 'Salidas';
        $this->tiposMovimiento  = $this->getTiposMovimiento();
        $this->origenes  = $this->getAlmacenOrigen();
        $this->destinos  = $this->getAlmacenesDestino();
        
        $this->resetData();
        
    }
    function getTiposMovimiento() : array {
        $tipos = select_values('tipo_movimiento', 'descripcion', ['tipoMov', $this->type], ['descripcion', 'asc']);
        //elimina el item 3 que es de tipo OTM
        if (array_key_exists(3, $tipos)) {
            unset($tipos[3]);
        }
        if (array_key_exists(6, $tipos)) {
            unset($tipos[6]);
        }
        return $tipos;
    }
    function getAlmacenesDestino():array {
        //para entradas
        if($this->type == 'E'){
            $destino = $this->almacenService->getAlmacenWithStockControl();
        }else{ //para salidas
            $destino = select_values('almacen', 'descripcion', ['esActivo', 1], ['descripcion', 'asc']);
        }
        return $destino;
    }
    function getAlmacenOrigen():array {
        //para entradas
        if($this->type == 'E'){
            $destino = select_values('almacen', 'descripcion', ['esActivo', 1], ['descripcion', 'asc']);
        }else{ //para salidas
            $destino = $this->almacenService->getAlmacenWithStockControl();
        }
        return $destino;
    }

    function resetData() : void {
        $this->movimiento = $this->service->getInstance();
        $this->movimiento->fecha = date('Y-m-d');
        $this->toggleDestino = $this->toggleOrigen = true;
        $this->detalles = [];
    }

    function initData($id) : void {
        if(empty($id)) {
            $this->modalTitle = 'Registrar movimiento de '.($this->type === 'E' ? 'Entrada' : 'Salida');
            $this->resetData();
        } else {
            $this->modalTitle = 'Editar movimiento de '.($this->type === 'E' ? 'Entrada' : 'Salida');
            $this->movimiento = $this->service->getById($id);
        }
    }
    function updatedMovimientoIdTipoMovimiento($value) : void {
        //para movimientos de entrada
        if($this->movimiento->idTipoMovimiento == ''){
            $this->toggleOrigen = $this->toggleDestino = true;
            $this->movimiento->idAlmacenOrigen = null;
            $this->movimiento->idAlmacenDestino = null;
            return;
        }

        if($this->type == 'E'){
            //1: ajuste de inventario, 4: compra
            if(in_array($value, [1,4])){
                $this->movimiento->idAlmacenOrigen = null;
                $this->toggleOrigen = true;
                $this->toggleDestino = false;
            }/* else if($value == 6){
                $this->toggleDestino = $this->toggleOrigen = false;
            } */
        }else{
            //5: ajuste de inventario
            if(in_array($value, [5])){
                $this->movimiento->idAlmacenDestino = null;
                $this->toggleOrigen = false;
                $this->toggleDestino = true;
            }else if($value == 2){ //distribucion
                $this->toggleDestino = $this->toggleOrigen = false;
            }
        }
    }


    function showModal($id = "") : void {
        
        $this->initData($id);
        $this->resetValidation();
        $this->dispatch('openModal');
    }

    function hideModal(){
        $this->dispatch('closeModal');
    }
    function rules() : array {
        $rules = [
            'movimiento.numero'             => 'required',
            'movimiento.fecha'              => 'required|date',
            'movimiento.idTipoMovimiento'   => 'required',
            'movimiento.idAlmacenOrigen'    => '',
            'movimiento.idAlmacenDestino'   => ''
        ];
        return $rules;
    }
    function addItem() : void {
        $item = [
            'id' => null,
            'idMovimiento' => null,
            'idProducto' => '',
            'nombre' => '',
            'codigo' => '',
            'tipo' => '',
            'idUnidadMedida' => '',
            'unidadMedida' => '',
            'idTipoProducto' => '',
            'marca' => '',
            'cantidad' => 0,
            'precio' => '',
            'total' => '',
            'item' => ''
        ];
        array_push($this->detalles, $item);
        $this->dispatch('initSelect2itemsProducto', $this->detalles);
    }
    function updateRowProd($index) : void {
        
        $item = $this->detalles[$index];

        $precio = $item['precio'];
        $cantidad = $item['cantidad'];

        $this->detalles[$index]['total'] = round(($precio * $cantidad), 2);
    }
    function selectedProducto($data, $index) : void {

        $item = $this->detalles[$index];
        
        $this->detalles[$index]['idProducto']  = $data['id'];
        $this->detalles[$index]['idTipoProducto']  = $data['idTipoProducto'];
        $this->detalles[$index]['tipo']  = $data['tipo'];
        $this->detalles[$index]['marca']       = $data['marca'];
        $this->detalles[$index]['idUnidadMedida']    = $data['idUnidadMedida'];
        $this->detalles[$index]['unidadMedida']    = $data['unidadMedida'];
        $this->detalles[$index]['precio']      = $data['precio'];
        $this->detalles[$index]['cantidad']    = $item['cantidad'] == 0 ? 1 : $item['cantidad'];
        $this->detalles[$index]['nombre']      = $data['nombre'];
        $this->detalles[$index]['codigo']      = $data['codigo'];
        $this->updateRowProd($index);
    }

    public function render()
    {
        return view('livewire.almacen.movimiento');
    }
}
