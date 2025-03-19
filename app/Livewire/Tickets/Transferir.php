<?php

namespace App\Livewire\Tickets;

use App\Events\AuditLog;
use App\Service\EmpleadoService;
use App\Service\TicketService;
use Livewire\Attributes\On;
use Livewire\Component;

class Transferir extends Component
{
    public $modalTitle, $modalId;

    public $ticket;
    public $empleados;

    private TicketService $ticketService;
    private EmpleadoService $empleadoService;

    function boot(TicketService $ticket, EmpleadoService $empleado) : void {
        $this->ticketService = $ticket;
        $this->empleadoService = $empleado;
    }

    function mount() : void {
        $this->ticket = $this->ticketService->getInstance();
        $this->modalTitle = "Transferir Ticket";
        $this->modalId = "mdl-transferir-ticket";
        $this->empleados = $this->empleadoService->empleadosOtm();
    }
    
    #[On('show-modal')]
    function showModal($idTicket) : void {
        $this->initData($idTicket);
        $this->resetValidation();
        $this->dispatch('openModal', $this->modalId);
    }
    function rules() : array {
        return [
            'ticket.idPersonalAtiende'  => 'required',
            'ticket.idServicioAtiende'  => 'required',
            'ticket.idEstadoTicket'     => 'required',
            'ticket.tipoAtencion'       => '',
        ];
    }
    

    function initData($idTicket) : void {
        $this->ticket = $this->ticketService->findById($idTicket);
        $this->dispatch('selectedEmpleado', $this->ticket->idPersonalAtiende);
    }
    function selecEmpleado($idPersonal) : void {
        $employee = $this->empleadoService->findById($idPersonal);
        $this->ticket->idPersonalAtiende = $idPersonal;
        $this->ticket->idServicioAtiende = $employee->servicioId;
        $this->ticket->idEstadoTicket = 2;  //vuelve a estado para que seleccione si quiere hacer otm o actividad
        $this->ticket->tipoAtencion = null;
    }
    function store() : void {
        


        $resp = $this->ticketService->store($this->ticket);
        if($resp['type'] = 'success'){
            $this->dispatch('closeModal', $this->modalId);
            $this->dispatch('update-page')->to('tickets.listar');

            $index = array_search($this->ticket->idPersonalAtiende, array_column($this->empleados, 'id'));
            AuditLog::dispatch('ticket', $this->ticket->id, 'U', 'Transfiere ticket ticket nro: '.$this->ticket->numero.' => '.$this->empleados[$index]['text']);
        }
    }

    public function render()
    {
        return view('livewire.tickets.transferir');
    }
}
