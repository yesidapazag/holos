<?php

namespace App\Livewire\Tickets;

use App\Models\DepartamentoHospital;
use App\Models\Empleado;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\OtmTicket as Ticket;
use Illuminate\Support\Facades\DB;

class Listar extends Component
{
    use WithPagination;

    public $tituloPagina, $tituloModal;
    public $search;
    public $crud, $user;

    public $servicios;

    public $mdlTitle, $mdlId;
    public Ticket $ticket;

    public function mount(Request $request) : void {
        $this->mdlId = "mdl-ticket";
        $this->search = "";
        $this->tituloPagina = "Listado de Tickets";
        $this->crud = $request->attributes->get('permisos');
        $this->user = Empleado::find(auth()->user()->id);
        $departamentosOtm = DepartamentoHospital::where('realizaOtm', 1)->pluck('id')->toArray();

        $where = in_array($this->user->departamentoId, $departamentosOtm) 
                ? ['departamentoId', $this->user->departamentoId] 
                : ['id', $this->user->servicioId];
        $this->servicios = select_values("servicio", "descripcion", $where, ["descripcion", "ASC"]);
        $this->resetData();
    }

    function resetData() : void {
        $this->ticket = new Ticket();

    }
    function initializeData($id) : void {
        if(empty($id)){
            $this->mdlTitle = "Registrar Ticket";
            $this->resetData();
        }else{
            $this->mdlTitle = "Editar Ticket";
            $this->ticket = Ticket::find($id);
        }
    }
    function showMdlTicket($id = "") : void {
        $this->initializeData($id);
        $this->resetValidation();
        $this->dispatch('openModal', $this->mdlId);
    }
    function closeMdlTicket(){
        $this->dispatch('closeModal', $this->mdlId);
    }

    function rules() : array {
        $rules = [
            'ticket.idServicio' => 'required',
            'ticket.equipo' => 'required',
            'ticket.anexo' => '',
            'ticket.detalleProblema' => 'required'
        ];

        return $rules;
    }
    function validationAttributes() : array {
        $attributes = [
            'ticket.idServicio' => 'servicio',
            'ticket.detalleProblema' => 'detalle del problema'
        ];

        return $attributes;
    }
    public function store()
    {

        $this->validate();

        if(isset($this->ticket->idEstadoTicket) && $this->ticket->idEstadoTicket != 1){
            $resp["type"] = 'error';
            $resp["message"] = 'Solo puedes actualizar un ticket en estado pendiente';
        }else{
            DB::beginTransaction();
    
            try {
    
                if(!is_null($this->ticket->id) && $this->ticket->id != ""){
                    $message = "Actualizado con exito";
                }else{
                    $message = "Registrado con exito";
                    $this->ticket->idSolicita = $this->user->id;
                    $this->ticket->idEstadoTicket = 1; //1 por defecto para pendiente
                    $this->ticket->fechaCreacion = now();
                }
                $this->ticket->save();
    
                $resp["type"] = 'success';
                $resp["message"] = $message;
    
                DB::commit();
    
                $this->closeMdlTicket();
            } catch (\Exception $e) {
                DB::rollback();
                $resp["type"] = 'error';
                $resp["message"] = 'No se pudo guardar los datos'. $e->getMessage();
            }
        }

        $this->dispatch('alert', $resp);
    }

    function setEstado($id, $estado) : void {
            
        //dd($id);
        $ticket = Ticket::find($id);
        if(auth()->user()->id == $ticket->idSolicita && $estado != 6){
            $this->dispatch('alert', ['type' => 'error', 'message' => 'No puedes actualizar tu propio ticket']);
        }else{
            $datos = [];
    
            if($estado == 2){
                $datos['idPersonalAtiende'] = auth()->user()->id;
                $datos['fechaAsignado'] = now();
            }
            
            Ticket::where('id', $id)->update(array_merge($datos, ['idEstadoTicket' => $estado]));
        }
    }

    function setTipo ($id, $tipo) : void {
        $datos = [];
        $datos['tipoAtencion'] = $tipo;
        $datos['idEstadoTicket'] = 3;
        Ticket::where('id', $id)->update($datos);
    }

    public function render()
    {
        $user = User::find(auth()->user()->id);
        $empleado = $user->empleado;

        $permisosIds = $user->getAllPermissions()->pluck('id')->toArray();
        //dd($this->crud);
        $tickets = Ticket::with('personalAtiende', 'servicio','estado')
                            ->orderBy('id', 'desc')
                            
                            ->paginate(10);
        //dd($tickets);

        return view('livewire.tickets.listar', compact('tickets'));
    }


}
