<?php

namespace App\Livewire\Tickets;

use App\Events\AuditLog;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\OtmTicket as TicketModel;
use App\Models\Empleado;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Http\Request;
use Livewire\Attributes\On;

class Ticket extends Component
{

    use WithPagination;

    public $crud;
    public $user;
    public $descripcion_equipo="", $descripcion_problema="";
    public $anexo_telefonico="";
    public $departamento;
    public $servicio;
    public $totServicio;
    public $idServicio="";

    public $mdlId, $mdlTitle;
    public TicketModel $ticket;

    function mount(Request $request) : void {

        $this->crud = $request->attributes->get('permisos');
        $this->user = Empleado::find(auth()->user()->id);
        $this->servicio = Servicio::where('id',$this->user->servicioId)->get();
        $departamento = $this->user->departamentoId; // GESTION Y ELECTRO UPS
        
        if($departamento == 4 || $departamento == 9)
            $this->servicio = Servicio::where('departamentoId', $departamento)->get();
        $this->totServicio = count($this->servicio);

        $this->mdlId = "mdl-ticket";
        $this->resetData();
    }
    function resetData() : void {
        $this->ticket = new TicketModel();
    }

    function inicializaDatos($id) : void {
        if(empty($id)){
            $this->mdlTitle = "Registrar Ticket";
        }else{
            $this->mdlTitle = "Editar Ticket";
        }
    }

    

    function rules() : array {
        $rules = [
            'descripcion_equipo' => 'required',
            'descripcion_problema' => 'required',
            'idServicio' => 'required'
        ];

        return $rules;
    }
    public function store()
    {

        if($this->totServicio==1){
            $this->user = Empleado::find(auth()->user()->id);
            $this->servicio = Servicio::where('id',$this->user->servicioId)->first();
            $this->idServicio = $this->servicio->id;
        }

        $this->validate();

        TicketModel::create([
            'idSolicita' => auth()->user()->id,
            'idServicio' => $this->idServicio,
            'idEstadoTicket' => 1,
            'fechaCreacion' => now(),
            'equipo' => $this->descripcion_equipo,
            'detalleProblema' => $this->descripcion_problema,
            'anexo' => $this->anexo_telefonico
        ]);

        $this->reset('descripcion_equipo', 'descripcion_problema', 'anexo_telefonico');
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Ticket creado con éxito']);
    }

    #[On('muestra-modal-ticket')]
    function muestraModal($id = "") : void {
        $this->inicializaDatos($id);
        $this->resetValidation();
        $this->dispatch('openModal', $this->mdlId);
    }
    function cierraModal(){
        $this->dispatch('closeModal', $this->mdlId);
    }

    public function render()
    {

        return view('livewire.tickets.ticket', 
            [
            
            ]);
        
    }
}
