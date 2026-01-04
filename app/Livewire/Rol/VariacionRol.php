<?php

namespace App\Livewire\Rol;

use App\Events\AuditLog;
use App\Models\Empleado;
use App\Models\Parametros;
use App\Models\Rol;
use App\Models\RolDetalle;
use App\Models\RolVariacion;
use App\Models\RolVariacionDetalle;
use App\Models\RolVariacionEstado;
use App\Models\Turno;
use App\Models\User;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithPagination;
use PhpParser\Builder\Param;

class VariacionRol extends Component
{
    use WithPagination;
    public $tituloPagina, $tituloModal;
    public $crud, $user;

    public $variacion, $detalle;

    public $anios, $meses, $turnos, $tipos, $minDate, $maxDate, $estados;

    public $search, $filMes, $filAnio, $filEstado;

    //detalle
    public $detaId, $detaFecha, $turnoActualId, $turnoCambioId;
    public $turnosProgramados;
    public $modalDetalleId, $detalleVariacion, $modalConfirmId, $modalConfirmTitle;

    public $turnosMT = 0;
    public $registros = 0;
    public $limiteRegistrosPorMes;
    public $limiteTurnoMTGD;

    public $observacion, $confirmId, $confirmEstado;

    public function mount(Request $request)
    {
        $this->user = Empleado::where('userId', auth()->user()->id)->first();
        $this->crud = $request->attributes->get('permisos');
        $this->limiteRegistrosPorMes = intval(Parametros::find(7)->valor);
        $this->limiteTurnoMTGD = intval(Parametros::find(8)->valor);
        $this->tituloPagina = "Solicitud de variacion de rol de trabajo";
        $this->modalDetalleId = 'mdl-detalle';
        $this->modalConfirmId = 'mdl-confirm';
        $this->modalConfirmTitle = "";
        $this->turnos = select_values('turno', 'abrev', [], ['abrev', 'asc']);
        
        $this->tipos = select_values('rol_variacion_tipo', 'descripcion', [], ['descripcion', 'asc']);
        $this->estados = select_values('rol_variacion_estado', 'descripcion', [], ['descripcion', 'asc']);
        
        $this->anios = getAnios();
        $this->meses = getMeses();
        $this->filMes   = (int) date('m');
        $this->filAnio  = (int) date('Y');
        $this->search   = "";
        $this->filEstado = "";

        $this->reseteaDatos();
        $this->detalleVariacion = new RolVariacion();
    }

    function reseteaDatos() : void {
        $this->variacion = new RolVariacion();
        $this->variacion->anio = intval(date('Y'));
        $this->variacion->mes = intval(date('m'));

        $this->detalle = [];
        $this->turnosProgramados = collect();
        $this->reseteDetalleItem();
        $this->changeYearMonth();
    }
    function changeYearMonth() {
        $this->turnosProgramados = $this->turnosProgramados();
        $this->turnosMT = $this->turnosProgramados->whereIn('turno', ['MT', 'GD'])->count();

        $this->registros = RolVariacion::where([
                    'anio' => $this->variacion->anio, 
                    'mes' => $this->variacion->mes,
                    'empleadoId' => $this->user->id
                ])
                ->whereNotIN('estadoId', [5,6,7,8])//no cuenta Rechazado Jefe, Rechazado RRHH, Rechazado Dirección, Anulado
                ->count();
        $this->detalle = [];

        //$this->minDate = Carbon::create($this->variacion->anio, $this->variacion->mes, 1)->startOfMonth()->toDateString();
        $this->minDate = Carbon::now()->addDay();
        $this->maxDate = Carbon::create($this->variacion->anio, $this->variacion->mes, 1)->endOfMonth();

        $this->reseteDetalleItem();
    }
    function changeDate(){
        $dateObject = Carbon::parse($this->detaFecha);

        $dia = $dateObject->day;
        $mes = $dateObject->month;
        $anio = $dateObject->year;

        /* if($year == date('Y') && $month == date('m')){
            dd($this->turnosProgramados);
        }else{
            $this->dispatch('alert', ['message' => 'Año o mes fuera de rango seleccionado', 'type' => 'error']);
        } */
        $turno = RolDetalle::where('dia', $dia)
                                ->whereHas('personal', function($q) use ($anio, $mes){
                                    $q->where('empleadoId', $this->user->id)
                                        ->whereHas('rol', function($qq) use ($anio, $mes){
                                            $qq->where(['anio' => $anio, 'mes' => $mes]);
                                        });
                                })
                                ->first();
        if(!is_null($turno)){
            $turno = Turno::where('abrev', $turno->turno)->first();
            if(!is_null($turno)){
                $this->turnoActualId = $turno->id;
            }else{
                $this->dispatch('alert', ['message' => 'Turno registrado no existe', 'type' => 'error']);
            }
        }else{
            $this->dispatch('alert', ['message' => 'No tiene turnos programados en la fecha seleccionada', 'type' => 'error']);
        }
    }
    function turnosProgramados(){
        $anio = $this->variacion->anio;
        $mes = $this->variacion->mes;
        
        $turnos = RolDetalle::whereHas('personal', function($q) use ($anio, $mes){
                                    $q->where('empleadoId', $this->user->id)
                                        ->whereHas('rol', function($qq) use ($anio, $mes){
                                            $qq->where(['anio' => $anio, 'mes' => $mes]);
                                        });
                                })
                                ->get();
        
        return $turnos;
        
    }
    function reseteDetalleItem() : void {
        $this->detaId = $this->detaFecha = $this->turnoActualId = $this->turnoCambioId = "";
    }
    function inicializaDatos($id = "") : void {
        if(empty($id)){
            $this->tituloModal = "Registrar Solicitud";
            $this->reseteaDatos();
            $this->turnosProgramados = $this->turnosProgramados();
        }else{
            $variacion = RolVariacion::find($id);
            $this->variacion = $variacion;
            $this->detalle = RolVariacionDetalle::where('variacionId', $id)->get()->map(function($item){
                $item->turnoActual = $this->turnos[$item->turnoActualId];
                $item->turnoCambio = $this->turnos[$item->turnoCambioId];
                return $item;
            })->toArray();
            $this->tituloModal = "Editar Solicitud";
        }
    }
    function validaAgregaDetalleItem(){

        $mensaje = [];

        $d = DateTime::createFromFormat('Y-m-d', $this->detaFecha);
        
        if($d && $d->format('Y-m-d') !== $this->detaFecha || empty($this->detaFecha)){
            $mensaje[] = "Debe seleccionar una fecha valida";
        }

        if(empty($this->turnoActualId)){
            $mensaje[] = 'Debe seleccionar un turno actual';
        }
        if(empty($this->turnoCambioId)){
            $mensaje[] = "Debe seleccionar un turno de cambio";
        }
        if(in_array($this->turnos[$this->turnoCambioId], ['MT', 'GD'])){
            if(($this->turnosMT + 1) > $this->limiteTurnoMTGD){
                $mensaje[] = "No puede agregar mas de ". $this->turnosMT ." turnos MT y/o GD";
            }
        }
        if($this->turnos[$this->turnoCambioId] == $this->turnos[$this->turnoActualId]){
            $mensaje[] = "Los turnos deben ser diferentes";
        }

        $validaFechaExistente = array_filter($this->detalle, function($item){
            return $item['fechaVariacion'] == $this->detaFecha;
        });

        if($validaFechaExistente){
            $mensaje[] = "La fecha de variación ya fue seleccionada";
        }

        $targetDate = Carbon::parse($this->detaFecha)->startOfDay();
        
        if(!$targetDate->between($this->minDate->startOfDay(), $this->maxDate->startOfDay())){
            $mensaje[] = "Los permisos son con 24 horas de anticipación";
            AuditLog::dispatch('variacion_rol', null, 'U', 'Intento de registro fechas no validas ('.
                $this->minDate->toDateString().' - '.$this->maxDate->toDateString().') -> '.$targetDate->toDateString());
        }

        return $mensaje;
    }
    function agregaDetalleItem() : void {

        $mensaje = $this->validaAgregaDetalleItem();

        if(empty($mensaje)){
            $item = [
                'fechaVariacion'    => $this->detaFecha,
                'turnoActualId'     => $this->turnoActualId,
                'turnoActual'       => $this->turnos[$this->turnoActualId],
                'turnoCambioId'     => $this->turnoCambioId,
                'turnoCambio'       => $this->turnos[$this->turnoCambioId]
            ];

            if(in_array($item['turnoCambio'], ['MT', 'GD']))
                $this->turnosMT++;
            if(in_array($item['turnoActual'], ['MT', 'GD']))
                $this->turnosMT--;
            
            array_push($this->detalle, $item);
            $this->reseteDetalleItem();

        }else{
            $resp["type"] = 'error';
            $resp["message"] = implode("<br>",$mensaje);
        
            $this->dispatch('alert', $resp);
        }
    }
    function eliminaItemDetalle($index) : void {
        if(in_array($this->detalle[$index]['turnoCambio'], ['MT', 'GD']))
            $this->turnosMT--;
        if(in_array($this->detalle[$index]['turnoActual'], ['MT', 'GD']))
            $this->turnosMT++;

        unset($this->detalle[$index]);
        $this->detalle = array_values($this->detalle);
    }


    function muestraModalDetalle($id = "") : void {

        if(!empty($id)){
            $this->detalleVariacion = RolVariacion::find($id);
            if(!is_null($this->detalleVariacion)){
                $this->dispatch('openModal', $this->modalDetalleId);
            }else{
                $resp["type"] = 'error';
                $resp["message"] = 'Registo no encontrado';
            
                $this->dispatch('alert', $resp);
            }
        }else{
            $resp["type"] = 'error';
            $resp["message"] = 'Registo vacio';
        
            $this->dispatch('alert', $resp);
        }

    }
    
    function muestraModal($id = "") : void {
        $this->inicializaDatos($id);
        $this->resetValidation();
        $this->dispatch('openModal');
    }
    function cierraModal(){
        $this->dispatch('closeModal');
    }

    function rules() : array {
        return [
            'variacion.anio'            => 'required',
            'variacion.mes'             => 'required',
            'variacion.justificante'    => 'required',
            'variacion.tipoId'          => 'required',
            'detalle'                   => 'required',
            'detalle.*.fechaVariacion'  => 'required',
            'detalle.*.turnoActualId'   => 'required',
            'detalle.*.turnoCambioId'   => 'required'
        ];
    }
    function messages() : array {
        return [
            'detalle.required'  => 'El detalle de turnos es obligatorio'
        ];
    }
    function validationAttributes() : array {
        $validation = [
            'variacion.tipoId' => 'tipo'
        ];

        foreach ($this->detalle as $i => $deta) {
            $validation['detalle.'.$i.'.turnoActualId'] = '('.($i+1).') turno actual';
            $validation['detalle.'.$i.'.turnoCambioId'] = '('.($i+1).') turno cambio';
            $validation['detalle.'.$i.'.fechaVariacion'] = '('.($i+1).') fecha';
        }

        return $validation;
    }
    function guardarDetalles($variacion){

        $detalle = array_map(function($item) {
            unset($item['turnoActual']);
            unset($item['turnoCambio']);
            return $item;
        }, $this->detalle);

        RolVariacionDetalle::whereNotIN('id', array_column($detalle, 'id'))->where('variacionId', $variacion->id)->delete();
        foreach ($detalle as $i => $deta) {
            if(isset($deta['id']) && !empty($deta['id'])){

            }else{
                $deta['variacionId'] = $variacion->id;
            }
            RolVariacionDetalle::updateOrCreate(['id' => isset($deta['id']) && !empty($deta['id']) ? $deta['id'] : null], $deta);
            
        }

    }
    function validaCantidadHoras(){
        $detalles = collect($this->detalle);

        $horasTurnoActual = 0;
        $horasTurnoCambio = 0;

        foreach ($detalles as $item) {
            $horasTurnoActual += Turno::where('abrev', $item['turnoActual'])->first()->horas;
            $horasTurnoCambio += Turno::where('abrev', $item['turnoCambio'])->first()->horas;
        }

        return $horasTurnoActual == $horasTurnoCambio;
    }
    function guardar() : void {
        $this->validate();
        if($this->turnosMT <= $this->limiteTurnoMTGD){
            if($this->validaCantidadHoras()){
                DB::beginTransaction();

                try {
        
                    if(!is_null($this->variacion->id) && $this->variacion->id != ""){
                        $message = "Actualizado con exito";
                        $logAction = 'U';
                    }else{
                        $message = "Registrado con exito";
                        $logAction = 'C';
        
                        $this->variacion->estadoId = 1;
                        $this->variacion->empleadoId = $this->user->id;
                        $this->variacion->departamentoId = $this->user->departamentoId;
                        $this->variacion->servicioId = $this->user->servicioId;
                    }
                    if($this->variacion->estadoId == 1){
        
                        $user = User::find(auth()->user()->id);
                        if($user->hasRole('Jefe departamento')){
                            $this->variacion->fechaRevisaJefe = now();
                            $this->variacion->jefeRevisaId = $this->user->id;
                            $this->variacion->estadoId = 2; //aprobado por jefe
                            $message = "Registrado con exito y aprobado como jefe de departamento";
                        }
                        
                        $this->variacion->save();

                        $variacionStr = [];
                        foreach ($this->detalle as $item) {
                            $variacionStr[] = date('d/m/Y', strtotime($item['fechaVariacion'])).' '.$item['turnoActual'].' -> '.$item['turnoCambio'];
                        }
                        AuditLog::dispatch('variacion_rol', $this->variacion->id, $logAction, implode(', ', $variacionStr));

                        $this->guardarDetalles($this->variacion);
            
                        $resp["message"] = $message;
                        $resp["type"] = 'success';
                    }else{
                        $resp["message"] = 'Solo se puede actualizar una solicitud que este en estado PENDIENTE';
                        $resp["type"] = 'error';
                    }
        
                    DB::commit();
                    
                    $this->cierraModal();
                } catch (\Exception $e) {
                    DB::rollback();
                    $resp["type"] = 'error';
                    $resp["message"] = 'No se pudo guardar los datos'. $e->getMessage();
                }
            }else{
                $resp["type"] = 'error';
                $resp["message"] = 'Los turnos actual y de cambio deben ser equivalentes';
            }
            
        }else{
            $resp["type"] = 'error';
            $resp["message"] = 'El numero maximo de turnos MT y/o GD son '.$this->turnosMT;
        }

        $this->dispatch('alert', $resp);
    }
    function setEstado($id, $estado, $observacion = "") {

        DB::beginTransaction();
        try{
            $variacion = RolVariacion::find($id);
            $variacion->estadoId = $estado;
            $variacion->observacion = $observacion;

            /* if(auth()->user()->id == $permiso->empleadoId && $estado != 6){
                $this->dispatch('alert', ['type' => 'error', 'message' => 'No puedes actualizar tu propio permiso']);
            }else{ */
            $datos = [];

            /* si revisa el jefe de area */
            if($estado == 2 || $estado == 5){
                $variacion->fechaRevisaJefe = now();
                $variacion->jefeRevisaId = $this->user->id;
                $resp['message'] = 'Actualizado con exito';
                $resp['type'] = 'success';
            }else if($estado == 3 || $estado == 6){ //si revisa rrhh
                $actualizaConDiccion = true;

                $variacion->fechaRevisaResponsable = now();
                $variacion->responsableRevisaId = $this->user->id;
                $resp['message'] = 'Actualizado con exito';
                $resp['type'] = 'success';

                //si actualiza como rrhh y esta activa la opcion de aprobar automatico como direccion
                if($actualizaConDiccion && $estado == 3){

                    //buscando el primer usuario que tenga como rol "Direccion"
                    $director = User::role('Direccion')->first();

                    //se asigna un estado de aprovado por dirección
                    $variacion->estadoId = 4;
                    $variacion->direccionRevisaId = is_null($director) ? null : $director->empleado->id;
                    $variacion->fechaRevisaDireccion = now();
                    $turnsMessages = $this->updateTurns($variacion);

                    $resp['message'] = 'Actualizado con exito incluido dirección. '.$turnsMessages;
                }
            }else if($estado == 4 || $estado == 7){ //si revisa direccion
                $variacion->direccionRevisaId = $this->user->id;
                $variacion->fechaRevisaDireccion = now();

                $resp['type'] = 'success';

                /* si el estado es 4, osea se aprueba se actualiza automaticamente el rol */
                if($estado == 4){
                    $messageTurnos = $this->updateTurns($variacion);
                    $resp['message'] = "Actualizado con exito. ".$messageTurnos;
                }else{
                    $resp['message'] = 'Rechazado con exito';
                }
            } else if($estado == 8){
                $resp['message'] = 'Anulado con exito';
                $resp['type'] = 'success';
            }
            $variacion->save();

            $estadoVariacion = RolVariacionEstado::find($estado);
            AuditLog::dispatch('variacion_rol', $variacion->id, 'U', 'Actualiza estado ('.$estadoVariacion->descripcion.')');
            //RolVariacion::where('id', $id)->update(array_merge($datos, ['estadoId' => $estado]));
            /* } */
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $resp["type"] = 'error';
            $resp["message"] = 'No se pudo guardar los datos'. $e->getMessage();
        }
        $this->dispatch('alert', $resp);

        if(!empty($observacion)){
            $this->dispatch('closeModal', $this->modalConfirmId);    
        }
    }
    public function openConfirmModal($id, $estado)
    {
        $this->modalConfirmTitle = "Rechazar solicitud";
        $this->observacion = ""; 
        $this->confirmId = $id;
        $this->confirmEstado = $estado;

        $this->dispatch('openModal', $this->modalConfirmId);
    }
    function storeEstado() : void {
        $this->setEstado($this->confirmId, $this->confirmEstado, $this->observacion);
    }

    function updateTurns($variacion) : string {
        $message = 'Actualizado en rol de forma automatica';
        foreach ($variacion->detalle as $item) {
            $dateObject = Carbon::parse($item->fechaVariacion);

            $dia = $dateObject->day;
            $mes = $dateObject->month;
            $anio = $dateObject->year;
            $empleadoId = $variacion->empleadoId;

            $programacion = RolDetalle::where('dia', $dia)
                                ->whereHas('personal', function($q) use ($anio, $mes, $empleadoId){
                                    $q->where('empleadoId', $empleadoId)
                                        ->whereHas('rol', function($qq) use ($anio, $mes){
                                            $qq->where(['anio' => $anio, 'mes' => $mes]);
                                        });
                                })
                                ->first();
            if(!is_null($programacion)){
                $programacion->turno = Turno::find($item->turnoCambioId)->abrev;
                $programacion->esActualizado = 1;
                $programacion->save();
            }else{
                $message = 'No se actualizo el turno en el rol. Actualizar manualmente';
            }
        }

        return $message;
    }
   
    public function updated($attribute, $value){
        if(in_array($attribute, ['search', 'filAnio', 'filMes'])){
            $this->resetPage();
        }
    }


    public function render()
    {
        /*
        1	permiso autoriza servicio
        2	permiso autoriza departamento
        3	permiso autoriza general
        */
        $user = User::find(auth()->user()->id);
        $permisosIds = $user->getAllPermissions()->pluck('id')->toArray();
        $empleado = $user->empleado;
        
        $solicitudes = RolVariacion::with('empleado','estado')
                                    ->when(!$user->hasPermissionTo(3) && $user->hasPermissionTo(2), function($q) use ($empleado){
                                        $q->where('departamentoId', $empleado->departamentoId);
                                    })
                                    ->when(!$user->hasPermissionTo(3) && !$user->hasPermissionTo(2) && $user->hasPermissionTo(1), function($q) use ($empleado){
                                        $q->where('servicioId', $empleado->servicioId);
                                    })
                                    ->when(!$user->hasPermissionTo(3) && !$user->hasPermissionTo(2) && !$user->hasPermissionTo(1), function($q) use ($empleado){
                                        $q->where('empleadoId', $empleado->id);
                                    })
                                    ->when(!empty($this->search), function($q){
                                        $q->whereHas('empleado', function($qq){
                                            $qq->search($this->search);
                                        });
                                    })
                                    ->when(!empty($this->filAnio), function($q){
                                        $q->where('anio', $this->filAnio);
                                    })
                                    ->when(!empty($this->filMes), function($q){
                                        $q->where('mes', $this->filMes);
                                    })
                                    ->when(!empty($this->filEstado), function($q){
                                        $q->where('estadoId', $this->filEstado);
                                    })
                                    ->orderBy('id', 'desc') 
                                    ->paginate(10);
        


        return view('livewire.rol.variacion-rol', 
            compact('solicitudes')
        );
    }
}
