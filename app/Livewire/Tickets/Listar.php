<?php

namespace App\Livewire\Tickets;

use App\Models\Actividad;
use App\Models\DepartamentoHospital;
use App\Models\Empleado;
use App\Models\OtmRegistro;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\OtmTicket as Ticket;
use App\Models\OtmTicket;
use App\Models\Servicio;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;

class Listar extends Component
{
    use WithPagination;

    public $tituloPagina, $tituloModal;
    public $search, $from, $to, $estadosTicket, $idEstadoTicket;
    public $crud, $user;

    public $servicios;

    public $mdlTitle, $mdlId;
    public Ticket $ticket;

    public $serviciosOtm;

    public function mount(Request $request) : void {
        $this->mdlId = "mdl-ticket";
        $this->search = $idEstadoTicket = "";
        $this->tituloPagina = "Listado de Tickets";
        $this->crud = $request->attributes->get('permisos');
        $this->user = Empleado::find(auth()->user()->id);
        $this->serviciosOtm = Servicio::where('realizaOtm', 1)->pluck('id')->toArray();
        $this->estadosTicket = select_values('otm_ticket_estados', 'descripcion', ['flag', 1], ["descripcion", "asc"]);

        $this->from = Carbon::now()->subDays(6)->format('Y-m-d');
        $this->to = Carbon::now()->format('Y-m-d');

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
            'ticket.idServicio'     => '',
            'ticket.equipo'         => 'required',
            'ticket.anexo'          => ['', 'max:15'],
            'ticket.detalleProblema' => 'required'
        ];

        return $rules;
    }
    function validationAttributes() : array {
        $attributes = [
            'ticket.idServicio'     => 'servicio',
            'ticket.detalleProblema' => 'detalle del problema'
        ];

        return $attributes;
    }
    function getNext() : int {
        $max = OtmTicket::orderBy('numero', 'desc')->first();
        if(is_null($max)){
            return 1;
        }else{
            return $max->numero + 1;
        }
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
                    $this->ticket->idServicio = $this->user->servicioId;
                    $this->ticket->idEstadoTicket = 1; //1 por defecto para pendiente
                    $this->ticket->fechaCreacion = now();
                    $this->ticket->numero = $this->getNext();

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

        //omite la validacion cuando es 5: anulado, 6: recepcionado
        if($this->user->id == $ticket->idSolicita && !in_array($estado, [5,6])){
            $this->dispatch('alert', ['type' => 'error', 'message' => 'No puedes actualizar tu propio ticket']);
        }else{
            $datos = [];
    
            if($estado == 2){
                $datos['idPersonalAtiende'] = $this->user->id;
                $datos['fechaAsignado'] = now();
            }else if($estado == 6){
                $datos['idRecepciona'] = $this->user->id;
                $datos['fechaValida'] = now();


                //verifica si tiene una otm relacionada
                $otm = OtmRegistro::where('idTicket', $ticket->id)->first();
                if(!is_null($otm)){
                    $otm->idRecepciona = $this->user->id;
                    $otm->fechaRecepciona = now();
                    $otm->save();
                }else{
                    //verifica si tiene actividad relacionada
                    $actividad = Actividad::where('idTicket', $ticket->id)->first();
                    if(!is_null($actividad)){
                        $actividad->idRecepciona = $this->user->id;
                        $actividad->fechaRecepciona = now();
                        $actividad->save();
                    }
                }

            }else if($estado == 5){
                $datos['idEstadoTicket'] = $estado;
                $datos['fechaValida'] = now();
            }
            
            Ticket::where('id', $id)->update(array_merge($datos, ['idEstadoTicket' => $estado]));
        }
    }

    function setTipo ($id, $tipo) : void {
        $ticket = Ticket::find($id);
        if($ticket->idEstadoTicket == 2){
            $datos = [];
            $datos['tipoAtencion'] = $tipo;
            $datos['idEstadoTicket'] = 3;
            Ticket::where('id', $id)->update($datos);
        }else{
            $this->dispatch('alert', ['type' => 'error', 'message' => 'No es posible actualizar']);
        }
    }
    #[On('update-range')]
    public function updateDateRange($start, $end)
    {
        $this->from = $start;
        $this->to = $end;
        $this->resetPage();
    }
    function updatedSearch($value) : void {
        $this->resetPage();
    }
    public function render()
    {
        $usr = User::find(auth()->user()->id);

        $tickets = Ticket::with('personalAtiende', 'servicio','estado')
                            ->when(!in_array($this->user->servicioId, $this->serviciosOtm) && 
                                !$usr->hasRole('Administrador'), function($q){
                                $q->where('idServicio', $this->user->servicioId);
                            })
                            ->when(!empty($this->search), function($q){
                                $q->where(function($qq){
                                    $qq->where('numero', 'like', '%'.intval($this->search).'%')
                                    ->orWhere('equipo', 'like', '%'.$this->search.'%')
                                    ->orWhere('detalleProblema', 'like', '%'.$this->search.'%');
                                })->orWhereHas('servicio', function($s){
                                    $s->where('descripcion', 'like', '%'.$this->search.'%');
                                });
                            })
                            ->when(!empty($this->idEstadoTicket), function($q){
                                $q->where('idEstadoTicket', $this->idEstadoTicket);
                            })
                            ->where(DB::raw('DATE(fechaCreacion)'), '>=', $this->from)
                            ->where(DB::raw('DATE(fechaCreacion)'), '<=', $this->to)
                            ->orderBy('id', 'desc')
                            ->paginate(10);

        return view('livewire.tickets.listar', compact('tickets'));
    }


}
