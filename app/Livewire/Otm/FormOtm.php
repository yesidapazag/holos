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
            
            $this->otm->fecha = date('Y-m-d');
            $this->otm->idSolicita = $this->ticket->idSolicita;
            $this->otm->idServSolicita = $this->ticket->idServicio;
            $this->otm->fechaSolicita = $this->ticket->fechaCreacion;
            $this->otm->idRegistra = $this->user->id;
            $this->otm->idServAtiende = $this->user->servicioId;
            $this->otm->numero = $this->getNext($this->user->servicioId);
            $this->otm->descripcionProblema = $this->ticket->detalleProblema;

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
        $this->resetValidation();
        $this->dispatch('openModal', $this->modalId);
    }
    function cierraModal(){
        $this->dispatch('closeModal', ['idModal' => $this->modalId]);
    }

    function rules() : array {
        $rules = [
            'otm.numero'            => 'required',
            'otm.fecha'             => 'date',
            'otm.idEstadoInicial'   => 'required',
            'otm.ubicFisica'        => 'required',
            'otm.descripcionProblema' => 'required',
            'otm.fechaSolicita'     => 'date|required',
            'otm.idPrioridad' => 'required',
            'otm.idTipoMantenimiento' => 'required',
            'otm.idModalidadAtencion' => 'required',
        ];
        return $rules;
    }



    

    public function render()
    {
        return view('livewire.otm.form-otm');
    }

}
