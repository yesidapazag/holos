<?php

namespace App\Livewire\Otm;

use App\Models\OtmRegistro;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Http\Request;
use App\Service\EmpleadoService;
use App\Service\OtmService;
use App\Service\TicketService;
use App\Service\UserService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;

class Listado extends Component
{
    use WithPagination;

    public $pageTitle, $modalTitle;
    public $search, $filServicioId, $servicios = [], $from, $to;
    public $crud, $empleado, $esAdmin;

    private EmpleadoService $empleadoService;
    private TicketService $ticketService;
    private UserService $userService;
    private OtmService $otmService;

    function boot(EmpleadoService $empleado, ticketService $ticket, UserService $user, OtmService $otm) :  void{
        $this->empleadoService = $empleado;
        $this->ticketService = $ticket;
        $this->userService = $user;
        $this->otmService = $otm;
    }

    public function mount(Request $request) : void {
        $this->crud = $request->attributes->get('permisos');
        $this->empleado = $this->empleadoService->findByCurrentUserId();
        $this->pageTitle = "Listado de Otm's";
        $this->search = "";
        $this->filServicioId = "";
        $this->from = Carbon::now()->subDays(6)->format('Y-m-d');
        $this->to = Carbon::now()->format('Y-m-d');

        $user = $this->userService->getCurrentUser();

        $this->esAdmin = $user->hasRole('Administrador');

        if($this->esAdmin){
            $this->servicios = select_values('servicio', 'descripcion', ['realizaOtm', 1], ['descripcion', 'asc']);
        }else{
            $this->filServicioId = $this->empleado->servicioId;
        }
    }
    #[On('update-range')]
    public function updateDateRange($start, $end)
    {
        $this->from = $start;
        $this->to = $end;
        $this->resetPage();
    }
    function updatedSearch() : void {
        $this->resetPage();
    }

    #[On('update-list')]
    function updateList() : void {}

    public function render() : View
    {
        //ticket pendientes de generar OTM para cada persona
        $tickets = $this->ticketService->getTicketOtmByEmployee($this->empleado->id);

        $otms = $this->otmService->getOtmPagination($this->empleado->id, $this->filServicioId, $this->search, $this->from, $this->to);
        
        return view('livewire.otm.listado', compact('otms','tickets'));
    }
}
