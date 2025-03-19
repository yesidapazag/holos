<?php

namespace App\Livewire\Otm;

use App\Events\AuditLog;
use App\Models\Almacen;
use App\Models\Movimiento;
use App\Models\OtmManoObra;
use App\Models\OtmProducto;
use App\Models\OtmRegistro;
use App\Models\OtmTicket;
use App\Models\OtmTrabajoRealizado;
use App\Models\Parametros;
use App\Models\TipoProducto;
use App\Service\EmpleadoService;
use App\Service\MovimientoService;
use App\Service\OtmService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Registro extends Component
{
    public string $title;
    public OtmTicket $ticket;
    public OtmRegistro $otm;
    public $empleado, $moIng, $moTec;
    public array $itemsManoObra, $itemsTrabajo, $itemsProducto, $estadosEquipo, $tiposPrioridad, $tiposEstadoMantenimiento, $tiposProducto,
        $tiposModalidadAtencion, $unidadMedida, $empleados;

    private EmpleadoService $empleadoService;
    private OtmService $otmService;
    private MovimientoService $movimientoService;

    public function boot(EmpleadoService $empleadoService, OtmService $otmService, MovimientoService $movimientoService) : void {
        $this->empleadoService = $empleadoService;
        $this->otmService = $otmService;
        $this->movimientoService = $movimientoService;

        $this->withValidator(function ($validator) {
            $validator->after(function ($validator) {
                if(count($this->itemsManoObra) < 1){
                    $validator->errors()->add('itemsManoObra', 'Debe agregar items en mano de obra.');
                }
                if(count($this->itemsTrabajo) < 1){
                    $validator->errors()->add('itemsTrabajo', 'Debe agregar descripción de trabajo realizado.');
                }
                if(count($this->itemsProducto) < 1){
                    $validator->errors()->add('itemsProducto', 'Debe agregar items en repuestos y materiales');
                }
            });
        });
    }

    public function mount($idOtm = "") : void {
        $this->empleado = $this->empleadoService->getCurrentEmployee();
        $parametros = Parametros::all();
        $this->moIng = floatval($parametros->where('id',5)->first()->valor);
        $this->moTec = floatval($parametros->where('id',6)->first()->valor);

        $this->estadosEquipo            = select_values('otm_estado_equipo', 'descripcion', [], ['descripcion', 'asc']);
        $this->tiposPrioridad           = select_values('otm_prioridad', 'descripcion', [], ['descripcion', 'asc']);
        $this->tiposEstadoMantenimiento = select_values('otm_tipo_mantenimiento', 'descripcion', [], ['descripcion', 'asc']);
        $this->tiposModalidadAtencion   = select_values('otm_modalidad_atencion', 'descripcion', [], ['descripcion', 'asc']);
        $this->unidadMedida             = select_values('unidad_medida', 'descripcion', [], ['descripcion', 'asc']);
        $this->tiposProducto            = select_values('tipo_producto', 'descripcion', [], ['descripcion', 'asc']);
        $this->empleados                = $this->getEmpleadosOtm();

        
        $this->initData($idOtm, request()->get('tkt'));
    }
    function getEmpleadosOtm() : array {
        return $this->empleadoService->empleadosOtm();
    }
    function selectedEquipo($id, $ubicacion) : void {
        $this->otm->idEquipo = $id;
        $this->otm->ubicFisica = $ubicacion;
    }
    function resetData() : void {
        $this->ticket = new OtmTicket();
        $this->otm = new OtmRegistro();
        $this->itemsManoObra = [];
        $this->itemsTrabajo = [];
        $this->itemsProducto = [];

        $this->addItemManoObra();
        $this->addItemTrabajo();
        $this->addItemProducto();
    }
    function initData($id, $tkt) : void {
        if(empty($id)){
            $this->title = "Registro de OTM";

            $this->resetData();
    
            if(!empty($tkt)){
                $this->ticket = OtmTicket::find($tkt);
            }
            $this->otm = $this->otmService->getEmptyOtmFromTicket($this->ticket);

        }else{
            $this->title = "Editar OTM";
            $this->otm = $this->otmService->getOtmForRegistro($id);

            $this->dispatch('selectedEquipo', $this->otm->equipo);

            $this->ticket = $this->otm->ticket;

            $this->itemsManoObra = $this->otm->manoObra->toArray();
            $this->itemsTrabajo = $this->otm->trabajoRealizado->toArray();
            $this->itemsProducto = $this->otm->productos->toArray();

            foreach ($this->itemsProducto as $i => $item) $this->itemsProducto[$i]['cantidad'] = format_decimales($item['cantidad']);



            $this->dispatch('initSelect2itemsManoObra', count($this->itemsManoObra));
            $this->dispatch('initSelect2itemsProducto', $this->itemsProducto);

            $this->updateTotal();
        }
    }
    function getNext(int $servicioId) : int {
        $otm = OtmRegistro::where('idServAtiende', $servicioId)->orderBy('numero', 'desc')->first();

        return is_null($otm) ? 1 : $otm->numero + 1;
    }


    /*********************************** MANO OBRA ******************************************** */
    function addItemManoObra() : void {
        $item = [
            'id'            => null,
            'idOtm'         => null,
            'idPersonal'    => null,
            'horas'         => 0,
            'minutos'       => 30,
            'costoHora'     => 0,
            'total'         => 0
        ];
        array_push($this->itemsManoObra, $item);
        $this->dispatch('initSelect2itemsManoObra', count($this->itemsManoObra), 2);
        /* if(count($this->itemsManoObra) == 1){
            $this->selectedEmpleado(idPersonal: $this->empleado->id, index: 0);
        } */
    }
    function deleteItemManoObra($index) : void {
        unset($this->itemsManoObra[$index]);
        $this->itemsManoObra = array_values($this->itemsManoObra);
        $this->dispatch('initSelect2itemsManoObra', count($this->itemsManoObra));
        $this->updateTotal();
    }
    function selectedEmpleado($idPersonal, $index) : void {
        $empleado = $this->empleadoService->findByIdWith($idPersonal, ['cargo']);
        $this->itemsManoObra[$index]['idPersonal'] = $idPersonal;
        $this->itemsManoObra[$index]['costoHora'] = $empleado->cargo->otmCargo == 'ESPECIALISTA' ? $this->moIng : $this->moTec;
        $this->updateRowMo($index);
    }
    function updateRowMo($index) : void {
        $item = $this->itemsManoObra[$index];

        $costoHora = $item['costoHora'];
        $horas = abs($item['horas']);
        $minutos = $item['minutos'];
        $total = 0;
        
        $horasTrabajadasDecimal = intval($horas) + (intval($minutos) / 60);
        $total = $costoHora * $horasTrabajadasDecimal;

        $this->itemsManoObra[$index]['horas'] = $horas;
        $this->itemsManoObra[$index]['total'] = round($total,2);
        $this->itemsManoObra[$index]['costoHora'] = round($costoHora,2);
        $this->updateTotal();
    }
    function updateTotal() : void {
        $itemsManoObra = collect($this->itemsManoObra);
        $itemsProducto = collect($this->itemsProducto);
        
        $this->otm->costoManoObra = $itemsManoObra->sum('total');
        $this->otm->costoMateriales = $itemsProducto->sum('total');
        $this->otm->costoOtros = is_numeric($this->otm->costoOtros) ? $this->otm->costoOtros : 0;


        $this->otm->costoTotal = round($this->otm->costoManoObra + 
                                        $this->otm->costoMateriales + 
                                        $this->otm->costoOtros, 4);
    }
    /*********************************** TRABAJO REALIZADO ******************************************** */
    function addItemTrabajo() : void {
        $item = [
            'id'            => null,
            'idOtm'         => null,
            'descripcion'   => null,
        ];
        array_push($this->itemsTrabajo, $item);
    }
    function deleteItemTrabajo($index) : void {
        unset($this->itemsTrabajo[$index]);
        $this->itemsTrabajo = array_values($this->itemsTrabajo);
    }

    /*********************************** PRODUCTOS ******************************************** */
    function addItemProducto() : void {
        $item = [
            'id'            => null,
            'codigo'        => '',
            'nombre'        => '',
            'idOtm'         => null,
            'idProducto'    => null,
            'productoNombre'=> '',
            'idTipoProducto'=> '',
            'idUndMed'      => '',
            'marca'         => '',
            'cantidad'      => 0,
            'precio'        => 0,
            'total'         => 0,
            'tiposUnidad'   => [],
            'conversiones'  => [],
            'cantidadReal'  => 0,
            'orecioOriginal'=> 0,
        ];
        array_push($this->itemsProducto, $item);

        $this->dispatch('initSelect2itemsProducto', $this->itemsProducto);
    }
    function deleteItemProducto($index) : void {
        unset($this->itemsProducto[$index]);
        $this->itemsProducto = array_values($this->itemsProducto);
        $this->dispatch('initSelect2itemsProducto', $this->itemsProducto);
        $this->updateTotal();
    }
    function updateRowProd($index) : void {
        
        $this->itemsProducto[$index]['precio'] = $this->itemsProducto[$index]['precioOriginal'];
        $item = $this->itemsProducto[$index];
        $this->itemsProducto[$index]['cantidadReal'] = $item['cantidad'];
        
        $precio = $item['precio'];
        $cantidad = $item['cantidad'];
        $factor = 1;
        if($item['idUnidadMedidaOriginal'] != $item['idUndMed']){
            $itemCollect = collect($item['conversiones']);
            $filtro = $itemCollect->where('idUnidadOrigen', $item['idUndMed'])->first();
            if(!empty($filtro))
                $factor = floatval($filtro['factor']);
            $this->itemsProducto[$index]['cantidadReal'] = round(($cantidad * $factor), 4);
            $precio = round(($precio * $factor), 4);
            $this->itemsProducto[$index]['precio'] = $precio;
        }

        $this->itemsProducto[$index]['total'] = round(($precio * $cantidad), 4);
        

        $this->updateTotal();
    }
    function selectedProducto($data, $index) : void {
        
        $item = $this->itemsProducto[$index];
        $conversiones = array_map(fn($item) => $item, $data['conversiones']);
        
        $this->itemsProducto[$index]['tiposUnidad'] = array_merge([$data['idUnidadMedida']], array_column($conversiones, 'idUnidadOrigen'));
        
        $this->itemsProducto[$index]['idProducto']  = $data['id'];
        $this->itemsProducto[$index]['productoNombre']  = $data['nombre'];
        $this->itemsProducto[$index]['idTipoProducto']  = $data['idTipo'];
        $this->itemsProducto[$index]['marca']       = $data['marca'];
        $this->itemsProducto[$index]['idUndMed']    = $data['idUnidadMedida'];
        $this->itemsProducto[$index]['idUnidadMedidaOriginal']  = $data['idUnidadMedida'];
        $this->itemsProducto[$index]['precio']      = $data['esConsumible'] == 1 ? $data['precio'] : 0;
        //$this->itemsProducto[$index]['cantidad']    = $item['cantidad'] == 0 ? 1 : $item['cantidad'];

        $this->itemsProducto[$index]['nombre']      = $data['nombre'];
        $this->itemsProducto[$index]['codigo']      = $data['codigo'];
        $this->itemsProducto[$index]['conversiones']  = $data['conversiones'];
        $this->itemsProducto[$index]['precioOriginal']  = $this->itemsProducto[$index]['precio'];
        
        $this->updateRowProd($index);
    }

    function rules() : array {
        $rules = [
            'otm.numero'                    => 'required',
            'otm.fecha'                     => 'date',
            'otm.idSolicita'                => 'required',
            'otm.idServSolicita'            => 'required',
            'otm.fechaSolicita'             => 'date|required',
            //'otm.idRegistra'              => 'required',
            'otm.idServAtiende'             => 'required',
            'otm.ubicFisica'                => 'required',
            'otm.idEquipo'                  => 'required',
            'otm.descripcionProblema'       => 'required',
            'otm.diagTecnico'               => 'required',
            'otm.idPrioridad'               => 'required',
            'otm.idTipoMantenimiento'       => 'required',
            'otm.idModalidadAtencion'       => 'required',
            'otm.idEstadoInicial'           => 'required',
            'otm.idEstadoFinal'             => 'required',
            'otm.fechaInicio'               => 'date|required',
            'otm.fechaFin'                  => 'date|required|after:otm.fechaInicio',
            'otm.garantia'                  => '',
            'otm.recomendaciones'           => '',
            'otm.costoManoObra'             => 'required|numeric|gt:0',
            'otm.costoMateriales'           => 'required|numeric',
            'otm.costoOtros'                => 'required|numeric',
            'otm.costoTotal'                => 'required|numeric|gt:0',
            'otm.detalleOtrosCostos'        => '',
            'otm.idTicket'                  => '',
            'otm.esFinalizado'              => '',
            'otm.observaciones'             => '',
            'itemsManoObra.*.idPersonal'    => 'required',
            'itemsManoObra.*.costoHora'     => 'required|numeric|gt:0',
            'itemsManoObra.*.total'         => 'required|numeric|gt:0',
            'itemsTrabajo.*.descripcion'    => 'required',
            'itemsProducto.*.idProducto'    => '',
            'itemsProducto.*.idTipoProducto' => 'required',
            'itemsProducto.*.idUndMed'      => 'required',
            'itemsProducto.*.marca'         => 'required',
            'itemsProducto.*.cantidad'      => 'required|numeric|gt:0',
            'itemsProducto.*.precio'        => 'required|numeric',
            'itemsProducto.*.total'         => 'required|numeric',
        ];
        return $rules;
    }
    function validationAttributes() : array {
        $attributes = [
            'otm.idEquipo'              => 'equipo',
            'otm.diagTecnico'           => 'diagnóstico técnico',
            'otm.idModalidadAtencion'   => 'modalidad atención',
            'otm.idPrioridad'           => 'prioridad',
            'otm.ubicFisica'            => 'ubicación física',
            'otm.idTipoMantenimiento'   => 'tipo de mantenimiento',
            'otm.idEstadoInicial'       => 'estado inicial',
            'otm.idEstadoFinal'         => 'estado final',
        ];
        foreach ($this->itemsManoObra as $index => $value) {
            $attributes['itemsManoObra.'.$index.'.idPersonal'] = '['.($index + 1).'] encargado de mantenimiento';
            $attributes['itemsManoObra.'.$index.'.costoHora'] = '['.($index + 1).'] valor hora/hombre';
            $attributes['itemsManoObra.'.$index.'.total'] = '['.($index + 1).'] costo M.O.';
            
        }
        foreach ($this->itemsTrabajo as $index => $value) {
            $attributes['itemsTrabajo.'.$index.'.descripcion'] = '['.($index + 1).'] descripcion trabajo realizado';
        }

        foreach ($this->itemsProducto as $index => $value) {
            $attributes['itemsProducto.'.$index.'.idProducto'] = '['.($index + 1).'] producto/material/repuesto';
            $attributes['itemsProducto.'.$index.'.idTipoProducto'] = '['.($index + 1).'] tipo';
            $attributes['itemsProducto.'.$index.'.idUndMed'] = '['.($index + 1).'] unidad de medida';
            $attributes['itemsProducto.'.$index.'.marca'] = '['.($index + 1).'] marca';
            $attributes['itemsProducto.'.$index.'.cantidad'] = '['.($index + 1).'] cantidad';
            $attributes['itemsProducto.'.$index.'.precio'] = '['.($index + 1).'] costo unitario';
            $attributes['itemsProducto.'.$index.'.total'] = '['.($index + 1).'] costo parcial';
        }

        return $attributes;
    }

    function storeTrabajo($idOtm) : void {
        $ids = array_filter(array_column($this->itemsTrabajo, 'id'), function($item){
            return !is_null($item);
        });

        OtmTrabajoRealizado::where('idOtm', $idOtm)
                            ->whereNotIn('id', $ids)
                            ->delete();

        foreach ($this->itemsTrabajo as $item) {
            OtmTrabajoRealizado::updateOrCreate([
                'id' => $item['id']
            ],[
                'idOtm'     => $idOtm,
                'descripcion'=> $item['descripcion']
            ]);
        }
    }
    function storeManoObra($idOtm) : void {
        
        $ids = array_filter(array_column($this->itemsManoObra, 'id'), function($item){
            return !is_null($item);
        });

        OtmManoObra::where('idOtm', $idOtm)
                        ->whereNotIn('id', $ids)
                        ->delete();

        foreach ($this->itemsManoObra as $item) {
            OtmManoObra::updateOrCreate([
                'id' => $item['id']
            ],[
                'idOtm'     => $idOtm,
                'idPersonal'=> $item['idPersonal'],
                'horas'     => $item['horas'],
                'minutos'   => $item['minutos'],
                'costoHora' => $item['costoHora'],
                'total'     => $item['total']
            ]);
        }
    }
    function storeProductos($idOtm) : void {
        
        $ids = array_filter(array_column($this->itemsProducto, 'id'), function($item){
            return !is_null($item);
        });

        OtmProducto::where('idOtm', $idOtm)
                        ->whereNotIn('id', $ids)
                        ->delete();

        foreach ($this->itemsProducto as $item) {
            OtmProducto::updateOrCreate([
                'id' => $item['id']
            ],[
                'idOtm'             => $idOtm,
                'idProducto'        => $item['idProducto'] ?: null,
                'productoNombre'    => $item['productoNombre'],
                'idTipoProducto'    => $item['idTipoProducto'] ?: null,
                'idUndMed'          => $item['idUndMed'],
                'idUnidadMedidaOriginal' => $item['idUnidadMedidaOriginal'] ?: null,
                'precioOriginal'    => $item['precioOriginal'] ?: null,
                'marca'             => $item['marca'],
                'cantidad'          => $item['cantidad'],
                'cantidadReal'      => $item['cantidadReal'] ?: null,
                'precio'            => $item['precio'],
                'total'             => $item['total']
            ]);
        }
    }
    function storeMovimientoProductos() {
        
        $tiposProducttoConsumibles = TipoProducto::where('esConsumible', 1)->get()->pluck('id')->toArray();

        $productos = [];
        $total = 0;
        foreach ($this->itemsProducto as $producto) {
            if(in_array($producto['idTipoProducto'], $tiposProducttoConsumibles)){
                $productos[] = [
                    "id" => null,
                    "idMovimiento" => null,
                    "idProducto" => $producto['idProducto'],
                    "idUnidadMedida" => $producto['idUnidadMedidaOriginal'],
                    "idTipoProducto" => $producto['idTipoProducto'],
                    "marca" => $producto['marca'],
                    "cantidad" => $producto['cantidadReal'],
                    "precio" => $producto['precio'],
                    "total" => $producto['total'],
                ];
                $total += $producto['total'];
            }
        }

        

        if($this->otm->idMovimiento != null){
            $movimiento = Movimiento::withTrashed()->find($this->otm->idMovimiento);
            $movimiento->total = $total;
            
            //solo deberia entrar si hay productos
            //y el movimiento fue anulado
            if(!empty($productos) && !is_null($movimiento->deleted_at)){
                $movimiento->deleted_at = Null;
                $movimiento->idAnula = null;
            }
        }else{
            $almacen = Almacen::where('idServicio', $this->otm->idServAtiende)->first();
            $movimiento = new Movimiento();
            if(!is_null($almacen)){
                
                $movimiento->id = null;
                $movimiento->numero = 0;
                $movimiento->fecha = date('Y-m-d');
                $movimiento->nroRegistro = null;
                $movimiento->proveedorRuc = null;
                $movimiento->proveedorDesc = null;
                $movimiento->idTipoMovimiento = 3; //salida por OT;
                $movimiento->tipoMov = "S";
                $movimiento->idAlmacenOrigen = $almacen->id;
                $movimiento->idAlmacenDestino = null;
                $movimiento->observaciones = "";
                $movimiento->total = $total;
                $movimiento->idOtm = $this->otm->id;
                $movimiento->idRegistra = $this->empleado->id;
                $movimiento->idModifica = null;
                $movimiento->idAnula = null;
                $movimiento->idEmpleado = null;
            }
        }

        if(!empty($productos)){
            $resp = $this->movimientoService->store($movimiento, $productos);
            if($resp['type'] == 'success' && is_null($this->otm->idMovimiento)){
                $this->otm->idMovimiento = $resp['idMovimiento'];
                OtmRegistro::where('id', $this->otm->id)->update(['idMovimiento' => $resp['idMovimiento']]);
            }
        }else if(empty($productos) && $this->otm->idMovimiento != null){
            $this->movimientoService->delete($this->otm->idMovimiento);
        }
    }
    function store() : void {
        $this->validate();
        
        DB::beginTransaction();

            try {
                if(!is_null($this->otm->id) && $this->otm->id != ""){
                $message = "Actualizado con exito";
                $logAccion = 'U';
                $logMessage = 'Actualiza Otm nro: '.$this->otm->numero;
            }else{
                $message = "Registrado con exito";
                $logAccion = 'C';
                $logMessage = 'Registra Otm: '.$this->otm->numero;
                $this->otm->idRegistra = $this->empleado->id;
            }

            $this->otm->garantia            = !is_null($this->otm->garantia) ? $this->otm->garantia : '';
            $this->otm->recomendaciones     = !is_null($this->otm->recomendaciones) ? $this->otm->recomendaciones : '';
            $this->otm->detalleOtrosCostos  = !is_null($this->otm->detalleOtrosCostos) ? $this->otm->detalleOtrosCostos : '';
            $this->otm->observaciones       = !is_null($this->otm->observaciones) ? $this->otm->observaciones : '';
            $this->otm->esFinalizado        = $this->otm->esFinalizado == true ? 1 : 0;
            $this->otm->fechaInicio         = Carbon::createFromFormat('Y-m-d\TH:i', $this->otm->fechaInicio)->format('Y-m-d H:i:s');
            $this->otm->fechaFin            = Carbon::createFromFormat('Y-m-d\TH:i', $this->otm->fechaFin)->format('Y-m-d H:i:s');

            if($this->otm->esFinalizado == 1 && is_null($this->otm->idRecepciona)){
                $ticket = $this->otm->ticket;
                $ticket->idEstadoTicket = 4;
                $ticket->fechaFinalizado = now();
                $ticket->save();
            }
            
            $this->otm->save();
            $this->storeManoObra($this->otm->id);
            $this->storeTrabajo($this->otm->id);
            $this->storeProductos($this->otm->id);

            $this->storeMovimientoProductos($this->otm);

            AuditLog::dispatch('OTM', $this->otm->id, $logAccion, $message);

            $resp["type"] = 'success';
            $resp["message"] = $message;

            DB::commit();

        } catch (\Exception $e) {
            DB::rollback();
            $resp["type"] = 'error';
            $resp["message"] = 'No se pudo guardar los datos'. $e->getMessage();
        }

        if($resp['type'] == 'success'){
            session()->flash('message', $resp['message']);
            $this->redirectRoute('otmactividad.otm');
        }else{
            $this->dispatch('alert', $resp);
        }
    } 
    public function render()
    {
        return view('livewire.otm.registro');
    }

}
