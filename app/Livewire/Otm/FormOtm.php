<?php

namespace App\Livewire\Otm;

use App\Http\Controllers\EmpleadoController;
use App\Models\Empleado;
use App\Models\Equipo;
use Livewire\Component;
use App\Models\OtmTicket;
use App\Models\User;
use App\Models\Otm_modalidad_atenciones;
use App\Models\OtmManoObra;
use App\Models\OtmModalidadAtencion;
use App\Models\OtmProducto;
use App\Models\OtmRegistro;
use App\Models\OtmTrabajoRealizado;
use App\Models\Parametros;
use App\Models\Servicio;
use App\Service\EmpleadoService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;

use function Laravel\Prompts\select;

class FormOtm extends Component
{
    public $crud, $user;
    public $modalTitle, $modalId;

    public $estadosEquipo, $tiposPrioridad, $tiposEstadoMantenimiento, $tiposModalidadAtencion, $equipos;

    public $servicios;
    public $itemsManoObra, $empleados, $moIng, $moTec;

    public $itemsTrabajo;

    public $itemsProducto;
    public $unidadMedida;

    public OtmTicket $ticket;
    public OtmRegistro $otm;

    private EmpleadoService $empleadoService;

    public $usaIdProducto = false;

    function boot(EmpleadoService $empleado) : void {
        $this->empleadoService = $empleado;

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
    
    
    public function mount(){
        
        $this->user = $this->empleadoService->findByCurrentUserId();
        $parametros = Parametros::all();
        $this->moIng = floatval($parametros->where('id',5)->first()->valor);
        $this->moTec = floatval($parametros->where('id',6)->first()->valor);
        
        $this->modalId = "mdl-otm";
        /* $empleado = $user->empleado;
        $permisosId = $user->getAllPermissions()->pluck('id')->toArray(); */

        $this->estadosEquipo            = select_values('otm_estado_equipo', 'descripcion', [], ['descripcion', 'asc']);
        $this->tiposPrioridad           = select_values('otm_prioridad', 'descripcion', [], ['descripcion', 'asc']);
        $this->tiposEstadoMantenimiento = select_values('otm_tipo_mantenimiento', 'descripcion', [], ['descripcion', 'asc']);
        $this->tiposModalidadAtencion   = select_values('otm_modalidad_atencion', 'descripcion', [], ['descripcion', 'asc']);
        $this->unidadMedida             = select_values('unidad_medida', 'descripcion', [], ['descripcion', 'asc']);
        $this->empleados                = $this->getEmpleadosOtm();


        $this->resetData();
    }
    function getEmpleadosOtm() : array {
        return $this->empleadoService->empleadosOtm();
    }
    function datosIniciales() : void {
        $this->otm->diagTecnico = "este es el diagnostico nomas";
        $this->otm->idModalidadAtencion = 1;
        $this->otm->idPrioridad = 1;
        $this->otm->idTipoMantenimiento = 1;
        $this->otm->fechaInicio = date('Y-m-d\TH:i');
        $this->otm->fechaFin = date('Y-m-d\TH:i');
        $this->otm->idEstadoInicial = 2;
        $this->otm->idEstadoFinal = 3;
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
            $this->modalTitle = "Registro de OTM";

            $this->resetData();
    
            if(!empty($tkt)){
                $this->ticket = OtmTicket::find($tkt);
            }
            
            $this->otm->fecha               = date('Y-m-d');
            $this->otm->idSolicita          = $this->ticket->idSolicita;
            $this->otm->idServSolicita      = $this->ticket->idServicio;
            $this->otm->fechaSolicita       = date('Y-m-d H:i', strtotime($this->ticket->fechaCreacion));
            
            $this->otm->idServAtiende       = $this->user->servicioId;
            $this->otm->numero              = $this->getNext($this->user->servicioId);
            $this->otm->descripcionProblema = $this->ticket->detalleProblema;
            $this->otm->idTicket            = $this->ticket->id;
            $this->otm->esFinalizado        = true;
            
            $this->otm->costoManoObra   = 0;
            $this->otm->costoMateriales = 0;
            $this->otm->costoOtros      = 0;
            $this->otm->costoTotal      = 0;

        }else{
            $this->modalTitle = "Editar OTM";
            $this->otm = OtmRegistro::with('manoObra')->find($id);
            
            $this->otm->fechaInicio = Carbon::createFromFormat('Y-m-d H:i:s', $this->otm->fechaInicio)->format('Y-m-d\TH:i');
            $this->otm->fechaFin = Carbon::createFromFormat('Y-m-d H:i:s', $this->otm->fechaFin)->format('Y-m-d\TH:i');
            
            $this->otm->esFinalizado = $this->otm->esFinalizado == 1 ? true : false;

            $this->dispatch('selectedEquipo', $this->otm->equipo);

            $this->ticket = $this->otm->ticket;

            $this->itemsManoObra = $this->otm->manoObra->toArray();
            $this->itemsTrabajo = $this->otm->trabajoRealizado->toArray();
            $this->itemsProducto = $this->otm->productos->map(function($item){
                $item->codigo = $item->producto->codigo;
                $item->nombre = $item->producto->descripcion;
                return $item;
            })->toArray();

            $this->dispatch('initSelect2itemsManoObra', count($this->itemsManoObra));
            $this->dispatch('initSelect2itemsProducto', $this->itemsProducto);

            $this->updateTotal();
        }
    }
    function getNext(int $servicioId) : int {
        $otm = OtmRegistro::where('idServAtiende', $servicioId)->orderBy('numero', 'desc')->first();

        return is_null($otm) ? 1 : $otm->numero + 1;
    }


    #[On('show-modal')]
    function showModal(int $id = null, int $tkt = null) : void {
        $this->initData($id, $tkt);
        /* if(empty($id))
            $this->datosIniciales(); */
        
        $this->resetValidation();
        $this->dispatch('openModal', $this->modalId);
    }
    function hideModal(){
        $this->dispatch('closeModal', $this->modalId);
    }

    function rules() : array {
        $rules = [
            'otm.numero'                => 'required',
            'otm.fecha'                 => 'date',
            'otm.idSolicita'            => 'required',
            'otm.idServSolicita'        => 'required',
            'otm.fechaSolicita'         => 'date|required',
            //'otm.idRegistra'            => 'required',
            'otm.idServAtiende'         => 'required',
            'otm.ubicFisica'            => 'required',
            'otm.idEquipo'              => 'required',
            'otm.descripcionProblema'   => 'required',
            'otm.diagTecnico'           => 'required',
            'otm.idPrioridad'           => 'required',
            'otm.idTipoMantenimiento'   => 'required',
            'otm.idModalidadAtencion'   => 'required',
            'otm.idEstadoInicial'       => 'required',
            'otm.idEstadoFinal'         => 'required',
            'otm.fechaInicio'           => 'date|required',
            'otm.fechaFin'              => 'date|required|after:otm.fechaInicio',
            'otm.garantia'              => '',
            'otm.recomendaciones'       => '',
            'otm.costoManoObra'         => 'required|numeric|gt:0',
            'otm.costoMateriales'       => 'required|numeric|gt:0',
            'otm.costoOtros'            => 'required|numeric',
            'otm.costoTotal'            => 'required|numeric|gt:0',
            'otm.detalleOtrosCostos'    => '',
            'otm.idTicket'              => '',
            'otm.esFinalizado'          => '',
            'otm.observaciones'         => '',
            'itemsManoObra.*.idPersonal'    => 'required',
            'itemsManoObra.*.costoHora'     => 'required|numeric|gt:0',
            'itemsManoObra.*.total'         => 'required|numeric|gt:0',
            'itemsTrabajo.*.descripcion'    => 'required',
            'itemsProducto.*.idProducto'    => 'required',
            'itemsProducto.*.idTipoProducto' => '',
            'itemsProducto.*.idUndMed'      => 'required',
            'itemsProducto.*.marca'         => 'required',
            'itemsProducto.*.cantidad'      => 'required|numeric|gt:0',
            'itemsProducto.*.precio'        => 'required|numeric|gt:0',
            'itemsProducto.*.total'         => 'required|numeric|gt:0',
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
            $attributes['itemsProducto.'.$index.'.idUndMed'] = '['.($index + 1).'] unidad de medida';
            $attributes['itemsProducto.'.$index.'.marca'] = '['.($index + 1).'] marca';
            $attributes['itemsProducto.'.$index.'.cantidad'] = '['.($index + 1).'] cantidad';
            $attributes['itemsProducto.'.$index.'.precio'] = '['.($index + 1).'] costo unitario';
            $attributes['itemsProducto.'.$index.'.total'] = '['.($index + 1).'] costo parcial';
        }

        return $attributes;
    }

    /* #[On('envia-datos-form')]
    function recibeDatosManoObra($datas) : void {
        $this->manoObra = $datas;
    } */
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
            $this->selectedEmpleado(idPersonal: $this->user->id, index: 0);
        } */
    }
    function deleteItemManoObra($index) : void {
        unset($this->itemsManoObra[$index]);
        $this->itemsManoObra = array_values($this->itemsManoObra);
        $this->dispatch('initSelect2itemsManoObra', count($this->itemsManoObra));
    }
    function selectedEmpleado($idPersonal, $index) : void {
        $empleado = Empleado::with('cargo')->find($idPersonal);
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
                                        $this->otm->costoOtros, 2);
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
            'idTipoProducto' => '',
            'idUndMed'      => '',
            'marca'         => '',
            'cantidad'      => 0,
            'precio'        => 0,
            'total'         => 0
        ];
        array_push($this->itemsProducto, $item);

        $this->dispatch('initSelect2itemsProducto', $this->itemsProducto);
    }
    function deleteItemProducto($index) : void {
        unset($this->itemsProducto[$index]);
        $this->itemsProducto = array_values($this->itemsProducto);
        $this->dispatch('initSelect2itemsProducto', $this->itemsProducto);
    }
    function updateRowProd($index) : void {
        
        $item = $this->itemsProducto[$index];

        $precio = $item['precio'];
        $cantidad = $item['cantidad'];

        $this->itemsProducto[$index]['total'] = round(($precio * $cantidad), 2);
        $this->updateTotal();
    }
    function selectedProducto($data, $index) : void {

        $item = $this->itemsProducto[$index];
        
        $this->itemsProducto[$index]['idProducto']  = $data['id'];
        $this->itemsProducto[$index]['idTipoProducto']  = $data['idTipo'];
        $this->itemsProducto[$index]['marca']       = $data['marca'];
        $this->itemsProducto[$index]['idUndMed']    = $data['idUnidadMedida'];
        $this->itemsProducto[$index]['precio']      = $data['precio'];
        $this->itemsProducto[$index]['cantidad']    = $item['cantidad'] == 0 ? 1 : $item['cantidad'];

        $this->itemsProducto[$index]['nombre']      = $data['nombre'];
        $this->itemsProducto[$index]['codigo']      = $data['codigo'];
        $this->updateRowProd($index);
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
                'idProducto'        => $item['idProducto'],
                'idTipoProducto'    => $item['idTipoProducto'],
                'idUndMed'          => $item['idUndMed'],
                'marca'             => $item['marca'],
                'cantidad'          => $item['cantidad'],
                'precio'            => $item['precio'],
                'total'             => $item['total']
            ]);
        }
    }
    function store() : void {
        //dd($this->otm, $this->itemsManoObra, $this->itemsTrabajo, $this->itemsProducto);
        
        $this->validate();

        DB::beginTransaction();

            try {
                if(!is_null($this->otm->id) && $this->otm->id != ""){
                $message = "Actualizado con exito";
            }else{
                $message = "Registrado con exito";
                $this->otm->idRegistra = $this->user->id;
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


            $resp["type"] = 'success';
            $resp["message"] = $message;

            DB::commit();
            
            $this->hideModal();
            $this->dispatch('update-list')->to('otm.listado');
        } catch (\Exception $e) {
            DB::rollback();
            $resp["type"] = 'error';
            $resp["message"] = 'No se pudo guardar los datos'. $e->getMessage();
        }
        
        $this->dispatch('alert', $resp);
        
    }     

    public function render()
    {
        return view('livewire.otm.form-otm');
    }

}
