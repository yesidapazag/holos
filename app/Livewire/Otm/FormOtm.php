<?php

namespace App\Livewire\Otm;

use App\Models\Empleado;
use App\Models\Equipo;
use Livewire\Component;
use App\Models\OtmTicket;
use App\Models\User;
use App\Models\Otm_modalidad_atenciones;
use App\Models\OtmModalidadAtencion;
use App\Models\OtmRegistro;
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

    public OtmTicket $ticket;
    public OtmRegistro $otm;
    
    
    public function mount(){
        
        $this->user = Empleado::where('userId', auth()->user()->id)->first();
        
        $this->modalId = "mdl-otm";
        /* $empleado = $user->empleado;
        $permisosId = $user->getAllPermissions()->pluck('id')->toArray(); */

        $this->estadosEquipo = select_values('otm_estado_equipo', 'descripcion', [], ['descripcion', 'asc']);
        $this->tiposPrioridad = select_values('otm_prioridad', 'descripcion', [], ['descripcion', 'asc']);
        $this->tiposEstadoMantenimiento = select_values('otm_tipo_mantenimiento', 'descripcion', [], ['descripcion', 'asc']);
        $this->tiposModalidadAtencion = select_values('otm_modalidad_atencion', 'descripcion', [], ['descripcion', 'asc']);
        

        $this->resetData();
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

        }else{

        }
    }
    function getNext(int $servicioId) : int {
        $otm = OtmRegistro::where('idServAtiende', $servicioId)->orderBy('numero', 'desc')->first();

        if(is_null($otm))
            return 1;

        return $otm->numero + 1;
    }


    #[On('show-modal')]
    function showModal(int $id = null, int $tkt = null) : void {
        $this->initData($id, $tkt);
        $this->datosIniciales();
        $this->resetValidation();
        $this->dispatch('openModal', $this->modalId);
    }
    function cierraModal(){
        $this->dispatch('closeModal', ['idModal' => $this->modalId]);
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
            'otm.fechaFin'              => 'date|required',
            'otm.garantia'              => '',
            'otm.recomendaciones'       => '',
            'otm.costoManoObra'         => '',
            'otm.costoMateriales'       => '',
            'otm.costoOtros'            => '',
            'otm.costoTotal'            => '',
            'otm.detalleOtrosCostos'    => '',
            'otm.idTicket'              => '',
        ];
        return $rules;
    }
    function validationAttributes() : array {
        $attributes = [
            'otm.idEquipo'              => 'requipo',
            'otm.diagTecnico'           => 'diagnóstico técnico',
            'otm.idModalidadAtencion'   => 'modalidad atención',
            'otm.idPrioridad'           => 'prioridad',
            'otm.idTipoMantenimiento'   => 'tipo de mantenimiento',
            'otm.idEstadoInicial'       => 'estado inicial',
            'otm.idEstadoFinal'         => 'estado final',
        ];

        return $attributes;
    }
    function store() : void {
        $this->validate();

        DB::beginTransaction();

            try {
                if(!is_null($this->otm->id) && $this->otm->id != ""){
                $message = "Actualizado con exito";
            }else{
                $message = "Registrado con exito";
                $this->otm->idRegistra = $this->user->id;
            }

            $this->otm->garantia   = !is_null($this->otm->garantia) ? $this->otm->garantia : '';
            $this->otm->recomendaciones   = !is_null($this->otm->recomendaciones) ? $this->otm->recomendaciones : '';
            $this->otm->detalleOtrosCostos   = !is_null($this->otm->detalleOtrosCostos) ? $this->otm->detalleOtrosCostos : '';

            $this->otm->costoManoObra   = 0;
            $this->otm->costoMateriales = 0;
            $this->otm->costoOtros      = 0;
            $this->otm->costoTotal      = 0;
            $this->otm->esFinalizado    = true;
            
            $this->otm->save();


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



    

    public function render()
    {
        return view('livewire.otm.form-otm');
    }

}
