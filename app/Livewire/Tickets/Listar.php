<?php

namespace App\Livewire\Tickets;

use App\Events\AuditLog;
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
use App\Service\TicketService;
use App\Service\UserService;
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

    private TicketService $ticketService;
    private UserService $userService;

    function boot(TicketService $ticket, UserService $user) : void {
        $this->ticketService = $ticket;
        $this->userService = $user;
    }

    public function mount(Request $request) : void {
        $this->mdlId = "mdl-ticket";
        $this->search = $idEstadoTicket = "";
        $this->tituloPagina = "Listado de Tickets";
        $this->crud = $request->attributes->get('permisos');
        $this->user = $this->userService->getCurrentUser();
        $this->serviciosOtm = Servicio::where('realizaOtm', 1)->pluck('id')->toArray();
        $this->estadosTicket = select_values('otm_ticket_estados', 'descripcion', ['flag', 1], ["descripcion", "asc"]);

        $this->from = Carbon::now()->subDays(6)->format('Y-m-d');
        $this->to = Carbon::now()->format('Y-m-d');

        $this->resetData();
    }

    function resetData() : void {
        $this->ticket = $this->ticketService->getInstance();

    }
    function initializeData($id) : void {
        if(empty($id)){
            $this->mdlTitle = "Registrar Ticket";
            $this->resetData();
        }else{
            $this->mdlTitle = "Editar Ticket";
            $this->ticket = $this->ticketService->findById($id);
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
    public function store()
    {
        $this->validate();

        if(isset($this->ticket->idEstadoTicket) && $this->ticket->idEstadoTicket != 1){
            $resp["type"] = 'error';
            $resp["message"] = 'Solo puedes actualizar un ticket en estado pendiente';
        }else{
            $resp = $this->ticketService->store($this->ticket, $this->user->empleado);

            if($resp['type'] == 'success') $this->closeMdlTicket();
        }

        $this->dispatch('alert', $resp);
    }

    function setEstado($id, $estado) : void {
        $ticket = Ticket::find($id);
        $empleado = $this->user->empleado;
        //omite la validacion cuando es 5: anulado, 6: recepcionado
        if($empleado->id == $ticket->idSolicita && !in_array($estado, [5,6])){
            $this->dispatch('alert', ['type' => 'error', 'message' => 'No puedes actualizar tu propio ticket']);
        }else{
            $datos = [];
            //ticket asignado
            if($estado == 2){
                $datos['idPersonalAtiende'] = $empleado->id;
                $datos['idServicioAtiende'] = $empleado->servicioId;
                $datos['fechaAsignado'] = now();
                AuditLog::dispatch('ticket', $ticket->id, 'U', 'Se asigno el ticket nro: '.$ticket->numero);
            }else if($estado == 6){ //recepcion de ticket
                $datos['idRecepciona'] = $empleado->id;
                $datos['fechaValida'] = now();

                AuditLog::dispatch('ticket', $ticket->id, 'U', 'Recepciona ticket nro: '.$ticket->numero);

                //verifica si tiene una otm relacionada
                $otm = OtmRegistro::where('idTicket', $ticket->id)->first();
                if(!is_null($otm)){
                    $otm->idRecepciona = $empleado->id;
                    $otm->fechaRecepciona = now();
                    $otm->save();
                    AuditLog::dispatch('otm', $otm->id, 'U', 'Recepciona otm mediante ticket nro: '.$ticket->numero);
                }else{
                    //verifica si tiene actividad relacionada
                    $actividad = Actividad::where('idTicket', $ticket->id)->first();
                    if(!is_null($actividad)){
                        $actividad->idRecepciona = $empleado->id;
                        $actividad->fechaRecepciona = now();
                        $actividad->save();

                        AuditLog::dispatch('actividad', $actividad->id, 'U', 'Recepcion actividad mediante el ticket nro: '.$ticket->numero);
                    }
                }

            }else if($estado == 5){ // ticket anulado
                $datos['idEstadoTicket'] = $estado;
                $datos['fechaValida'] = now();
                AuditLog::dispatch('ticket', $ticket->id, 'U', 'Anula ticket nro: '.$ticket->numero);
            }
            
            Ticket::where('id', $id)->update(array_merge($datos, ['idEstadoTicket' => $estado]));
        }
    }

    function setTipo ($id, $tipo) : void {
        $resp = $this->ticketService->setTipo($id, $tipo);
        if($resp['type'] == 'error')
            $this->dispatch('alert', $resp);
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
    #[On('update-page')]
    function updatePage() : void {}
    public function render()
    {

        $tickets = Ticket::with('personalAtiende', 'servicio','estado')
                            ->when(!in_array($this->user->empleado->servicioId, $this->serviciosOtm) && 
                                !$this->user->hasRole('Administrador'), function($q){
                                $q->where('idServicio', $this->user->empleado->servicioId);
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
