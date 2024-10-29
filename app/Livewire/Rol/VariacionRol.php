<?php

namespace App\Livewire\Rol;

use App\Models\RolVariacion;
use App\Models\RolVariacionDetalle;
use App\Models\User;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class VariacionRol extends Component
{
    use WithPagination;
    public $tituloPagina, $tituloModal;
    public $crud;

    public $variacion, $detalle;

    public $anios, $meses, $turnos;

    //detalle
    public $detaId, $detaFecha, $turnoActualId, $turnoCambioId;


    public function mount(Request $request)
    {
        $this->crud = $request->attributes->get('permisos');
        $this->tituloPagina = "Solicitud de variacion de rol de trabajo";
        $this->turnos = select_values('turno', 'abrev', [], ['abrev', 'asc']);
        
        $this->anios = getAnios();
        $this->meses = getMeses();

        $this->reseteaDatos();
    }

    function reseteaDatos() : void {
        $this->variacion = new RolVariacion();
        $this->variacion->anio = intval(date('Y'));
        $this->variacion->mes = intval(date('m'));


        $this->detalle = [];
        $this->reseteDetalleItem();
    }
    function reseteDetalleItem() : void {
        $this->detaId = $this->detaFecha = $this->turnoActualId = $this->turnoCambioId = "";
    }
    function inicializaDatos($id = "") : void {
        if(empty($id)){
            $this->tituloModal = "Registrar Solicitud";
            $this->reseteaDatos();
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
        return $mensaje;
    }
    function agregaDetalleItem() : void {

        $mensaje = $this->validaAgregaDetalleItem();

        if(empty($mensaje)){
            $item = [
                'fechaVariacion' => $this->detaFecha,
                'turnoActualId' => $this->turnoActualId,
                'turnoActual' => $this->turnos[$this->turnoActualId],
                'turnoCambioId' => $this->turnoCambioId,
                'turnoCambio' => $this->turnos[$this->turnoCambioId]
            ];
    
            array_push($this->detalle, $item);
            $this->reseteDetalleItem();

        }else{
            $resp["type"] = 'error';
            $resp["message"] = implode("<br>",$mensaje);
        
            $this->dispatch('alert', $resp);
        }
    }
    function eliminaItemDetalle($index) : void {
        unset($this->detalle[$index]);
        $this->detalle = array_values($this->detalle);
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
            'variacion.anio'    => 'required',
            'variacion.mes'     => 'required',
            'variacion.justificante' => 'required',
            'detalle'           => 'required',
            'detalle.*.fechaVariacion' => 'required',
            'detalle.*.turnoActualId' => 'required',
            'detalle.*.turnoCambioId' => 'required'
        ];
    }
    function messages() : array {
        return [
            'detalle.required'  => 'El detalle de turnos es obligatorio'
        ];
    }
    function validationAttributes() : array {
        $validation = [];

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

        foreach ($detalle as $deta) {
            if(isset($deta['id']) && !empty($deta['id'])){

            }else{
                $deta['variacionId'] = $variacion->id;
            }

            RolVariacionDetalle::updateOrCreate(['id' => isset($deta['id']) && !empty($deta['id']) ? $deta['id'] : null], $deta);
        }
    }
    function guardar() : void {
        $this->validate();
        
        DB::beginTransaction();

        try {

            if(!is_null($this->variacion->id) && $this->variacion->id != ""){
                $message = "Actualizado con exito";
            }else{
                $message = "Registrado con exito";

                $empleado = auth()->user()->empleado;

                $this->variacion->estadoId = 1;
                $this->variacion->empleadoId = $empleado->id;
                $this->variacion->departamentoId = $empleado->departamentoId;
                $this->variacion->servicioId = $empleado->servicioId;
            }
            $this->variacion->save();
            $this->guardarDetalles($this->variacion);

            $resp["type"] = 'success';
            $resp["message"] = $message;

            DB::commit();
            
            $this->cierraModal();
        } catch (\Exception $e) {
            DB::rollback();
            $resp["type"] = 'error';
            $resp["message"] = 'No se pudo guardar los datos'. $e->getMessage();
        }

        $this->dispatch('alert', $resp);
    }
    function setEstado($id, $estado) {
        $permiso = RolVariacion::find($id);
        /* if(auth()->user()->id == $permiso->empleadoId && $estado != 6){
            $this->dispatch('alert', ['type' => 'error', 'message' => 'No puedes actualizar tu propio permiso']);
        }else{ */
        $datos = [];

        if($estado == 2 || $estado == 4){
            $datos['jefeRevisaId'] = auth()->user()->empleado->id;
            $datos['fechaRevisaJefe'] = now();
        }else if($estado == 3 || $estado == 5){
            $datos['responsableRevisaId'] = auth()->user()->empleado->id;
            $datos['fechaRevisaResponsable'] = now();
        }
        
        RolVariacion::where('id', $id)->update(array_merge($datos, ['estadoId' => $estado]));
        /* } */
    }


    public function render()
    {
        $user = User::find(auth()->user()->id);
        $empleado = $user->empleado;
        
        $solicitudes = RolVariacion::with('empleado','estado')
                                    ->when($user->hasRole('Jefe departamento'), function($q) use ($empleado){
                                        $q->where('departamentoId', $empleado->departamentoId);
                                    })
                                    ->when(!$user->hasAnyRole(['Administrador','Jefe departamento','Recursos Humanos']), function($q) use ($empleado){
                                        $q->where('empleadoId', $empleado->id);
                                    })
                                    ->orderBy('id', 'desc') 
                                    ->paginate(10);
        


        return view('livewire.rol.variacion-rol', 
            compact('solicitudes')
        );
    }
}
