<?php

namespace App\Livewire\Actividad;

use App\Events\AuditLog;
use App\Models\Actividad as ActividadMdl;
use App\Models\Empleado;
use App\Models\OtmTicket;
use App\Service\EmpleadoService;
use App\Service\TicketService;
use App\Service\UserService;
use Carbon\Carbon;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Listado extends Component
{
    use WithPagination;
    
    public $pageTitle, $modalTitle;
    public $crud, $empleado;
    public $search, $filServicioId, $servicios = [], $from, $to, $esAdmin;

    private EmpleadoService $empleadoService;
    private TicketService $ticketService;
    private UserService $userService;
    
    public OtmTicket $ticket;

    public ActividadMdl $actividad;


    function boot(EmpleadoService $empleado, TicketService $ticket, UserService $user) :  void{
        $this->empleadoService = $empleado;
        $this->ticketService = $ticket;
        $this->userService = $user;
    }
    
    function mount(HttpRequest $request) : void {
        $this->crud = $request->attributes->get('permisos');
        
        $this->pageTitle = "Listado de actividades";
        $this->empleado = $this->empleadoService->findByCurrentUserId();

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

        $this->resetData();
    }
    function resetData() : void {
        $this->actividad = new ActividadMdl();
        
        $this->actividad->inicio = Carbon::now()->subMinutes(10)->format('Y-m-d\TH:i');
        $this->actividad->fin = Carbon::now()->format('Y-m-d\TH:i');

        $this->ticket = new OtmTicket();
    }
    function initializeData($id, $idTicket) : void {
        if(empty($id)){
            $this->modalTitle = "Registrar Actividad";
            $this->resetData();

            if(!is_null($idTicket)){
                $this->ticket = OtmTicket::firstWhere('id', $idTicket);
                $this->actividad->idTicket = $this->ticket->id;
            }
        }else{
            $this->modalTitle = "Editar Actividad";
            $this->actividad = ActividadMdl::find($id);
        }
    }
    function showModalTicket($idTicket) : void {
        $this->showModal(idTicket: $idTicket);
    }
    function showModal($id = "", $idTicket = null) : void {
        $this->initializeData($id, $idTicket);
        $this->resetValidation();
        $this->dispatch('openModal');
    }
    function closeModal(){
        $this->dispatch('closeModal');
    }

    function rules() : array {
        $rules = [
            'actividad.inicio'          => 'required|date',
            'actividad.fin'             => 'required|date|after_or_equal:actividad.inicio',
            /* 'actividad.esFinalizado'    => '', */
            'actividad.detalleActividad' => 'required',
            'actividad.idTicket'        => '',
            'actividad.idServicio'      => '',
            'actividad.idDepartamento'  => '',
        ];

        return $rules;
    }


    function guardar() : void {
        $this->validate();

        if(is_null($this->actividad->idRecepciona)){
            DB::beginTransaction();

            try {
    
                if(!is_null($this->actividad->id) && $this->actividad->id != ""){
                    $message = "Actualizado con exito";
                    $logAccion = 'U';
                }else{
                    $message = "Registrado con exito";
                    $logAccion = 'C';
                    $this->actividad->idRegistra    = $this->empleado->id;
                    $this->actividad->idServicio    = $this->empleado->servicioId;
                    $this->actividad->idDepartamento = $this->empleado->departamentoId;
        
                    if(!is_null($this->actividad->idTicket)){
                        $this->ticket->idEstadoTicket = 4; //finalizado
                        $this->ticket->fechaFinalizado = $this->actividad->fin;
                        $this->ticket->save();
                    }
                    
                }
                //$this->actividad->esFinalizado = $this->actividad->esFinalizado ? 1 : 0;
                
                $this->actividad->save();
                AuditLog::dispatch('actividad', $this->actividad->id, $logAccion, $message);
        
                $resp["type"] = 'success';
                $resp["message"] = $message;

                DB::commit();
                
                $this->closeModal();
            } catch (\Exception $e) {
                DB::rollback();
                $resp["type"] = 'error';
                $resp["message"] = 'No se pudo guardar los datos'. $e->getMessage();
            }
        }else{
            $resp["type"] = 'error';
            $resp["message"] = 'No se puede editar una actividad relacionada a un ticket que ya este recepcionado';
        }

        $this->dispatch('alert', $resp);
    }

    function deleteAct(int $id) : void {
        $actividad = ActividadMdl::find($id);
        if(is_null($actividad->idRecepciona)){
            DB::beginTransaction();

            try {
            
                $ticket = OtmTicket::find($actividad->idTicket);
                $ticket->idEstadoTicket = 3;
                $ticket->fechaFinalizado = null;
                $ticket->save();

                $actividad->delete();

                $resp["type"] = 'success';
                $resp["message"] = 'Eliminado con exito';

                DB::commit();
                    
            } catch (\Exception $e) {
                DB::rollback();
                $resp["type"] = 'error';
                $resp["message"] = 'No se pudo eliminar la actividad: '. $e->getMessage();
            }
        }else{
            $resp["type"] = 'error';
            $resp["message"] = 'No se puede eliminar una actividad relacionada a un ticket que ya este recepcionado';
        }

        $this->dispatch('alert', $resp);
    }

    #[On('update-range')]
    public function updateDateRange($start, $end)
    {
        $this->from = $start;
        $this->to = $end;
        $this->resetPage();
    }
    public function updated($attribute, $value){
        if(in_array($attribute, ['search','filServicioId'])){
            $this->resetPage();
        }
    }
    public function render()
    {
        $user = $this->userService->getCurrentUser();

        $esAdmin = $user->hasRole('Administrador');
        $esJefeServicio = $user->hasRole('Jefe Servicio');

        $actividades = ActividadMdl::with('ticket','servicio')
                                    ->when(!$esJefeServicio && !$esAdmin, function($q){
                                        $q->where('idRegistra', $this->empleado->id);
                                    })
                                    ->when(!empty($this->search), function($q){
                                        $q->where(function($qq){
                                            $qq->whereHas('servicio', function($s){
                                                $s->where('descripcion','like','%'.$this->search.'%');
                                            })
                                            ->orWhereHas('personal', function($p){
                                                $p->search($this->search);
                                            });

                                        });
                                    })
                                    ->when(!empty($this->filServicioId), function($q){
                                        $q->where('idServicio', $this->filServicioId);
                                    })
                                    ->where(DB::raw('DATE(inicio)'), '>=', $this->from)
                                    ->where(DB::raw('DATE(inicio)'), '<=', $this->to)
                                    ->orderBy('id','desc')
                                    ->paginate(10);
        

        //selecciona los tickets que sean del usuario actual, que esten en estado seleccionado y tipo ACT        
        $tickets = OtmTicket::where(['idPersonalAtiende' => $this->empleado->id,
                                            'idEstadoTicket' => 3,
                                            'tipoAtencion' => 'ACT'])->get();

        return view('livewire.actividad.listado', compact('actividades', 'tickets'));
    }
}
