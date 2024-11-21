<?php

namespace App\Livewire\Actividad;

use App\Models\Actividad as ActividadMdl;
use App\Models\Empleado;
use App\Models\OtmTicket;
use Carbon\Carbon;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Listado extends Component
{
    use WithPagination;
    
    public $pageTitle, $modalTitle;
    public $crud, $user;
    
    public OtmTicket $ticket;

    public ActividadMdl $actividad;


    function mount(HttpRequest $request) : void {
        $this->crud = $request->attributes->get('permisos');
        $this->pageTitle = "Listado de actividades";
        $this->user = Empleado::find(auth()->user()->id);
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
                }else{
                    $message = "Registrado con exito";
                    $this->actividad->idRegistra    = $this->user->id;
                    $this->actividad->idServicio    = $this->user->servicioId;
                    $this->actividad->idDepartamento = $this->user->departamentoId;
        
                    if(!is_null($this->actividad->idTicket)){
                        $this->ticket->idEstadoTicket = 4; //finalizado
                        $this->ticket->fechaFinalizado = $this->actividad->fin;
                        $this->ticket->save();
                    }
                }
                //$this->actividad->esFinalizado = $this->actividad->esFinalizado ? 1 : 0;
                
                $this->actividad->save();
        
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
    
    public function render()
    {
        $actividades = ActividadMdl::with('ticket')
                                    ->where('idRegistra', $this->user->id)
                                    ->orderBy('id','desc')
                                    ->paginate(10);
        

        //selecciona los tickets que sean del usuario actual, que esten en estado seleccionado y tipo ACT        
        $tickets = OtmTicket::where(['idPersonalAtiende' => $this->user->id,
                                            'idEstadoTicket' => 3,
                                            'tipoAtencion' => 'ACT'])->get();

        return view('livewire.actividad.listado', compact('actividades', 'tickets'));
    }
}
