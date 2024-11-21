<?php

namespace App\Livewire\Otm;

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

    public $estadosEquipo, $tiposPrioridad, $tiposEstadoMantenimiento, $tiposModalidadAtencion;

    public OtmTicket $ticket;
    public OtmRegistro $otm;
    
    
    public function mount(){
        
        //$this->user = User::find(auth()->user()->id);
        $this->modalTitle = "Registro de OTM";
        $this->modalId = "mdl-otm";
        /* $empleado = $user->empleado;
        $permisosId = $user->getAllPermissions()->pluck('id')->toArray(); */

        $this->estadosEquipo = select_values('otm_estado_equipo', 'descripcion', [], ['descripcion', 'asc']);
        $this->tiposPrioridad = select_values('otm_prioridad', 'descripcion', [], ['descripcion', 'asc']);
        $this->tiposEstadoMantenimiento = select_values('otm_tipo_mantenimiento', 'descripcion', [], ['descripcion', 'asc']);
        $this->tiposModalidadAtencion = select_values('otm_modalidad_atencion', 'descripcion', [], ['descripcion', 'asc']);

        $this->resetData();
    }
    function resetData() : void {
        $this->ticket = new OtmTicket();
        $this->otm = new OtmRegistro();
    }
    function initData($id, $tkt) : void {
        if(!empty($tkt)){
            $this->ticket = OtmTicket::find($tkt);
        }
    }

    public function render()
    {
        return view('livewire.otm.form-otm');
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

}
