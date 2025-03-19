<?php

namespace App\Livewire\Permiso;

use App\Events\AuditLog;
use App\Models\EstadoPermiso;
use App\Models\Permiso;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Solicitud extends Component
{
    use WithPagination;

    public $tituloPagina, $tituloModal;

    public $search;

    public $crud;

    public $idDepartamento, $idTipo, $idEstado;

    public $startDate, $endDate;

    function mount(Request $request) : void {
        $this->search = "";
        $this->tituloPagina = "Listado de solicitudes";
        $this->crud = $request->attributes->get('permisos');
        $this->idDepartamento = $this->idTipo = $this->idEstado = '';

        $this->startDate = Carbon::now()->format('Y-m-d');
        $this->endDate = Carbon::now()->format('Y-m-d');
    }

    #[On('update-range')]
    public function updateDateRange($start, $end)
    {
        $this->startDate = $start;
        $this->endDate = $end;
        $this->resetPage();
    }

    function setEstado($id, $estado) : void {

        $permiso = Permiso::find($id);
        if(auth()->user()->id == $permiso->empleadoId && $estado != 6){
            $this->dispatch('alert', ['type' => 'error', 'message' => 'No puedes actualizar tu propio permiso']);
        }else{
            $datos = [];
    
            if($estado == 2 || $estado == 3 || $estado == 6){
                $datos['autorizaId'] = auth()->user()->id;
                $datos['fechaHoraAutoriza'] = now();
            }else if($estado == 4){
                $datos['responsableSalidaId'] = auth()->user()->id;
                $datos['fechaHoraSalida'] = now();
            }else if($estado == 5){
                $datos['responsableRetornoId'] = auth()->user()->id;
                $datos['fechaHoraRetorno'] = now();
            }
            
            Permiso::where('id', $id)->update(array_merge($datos, ['estadoId' => $estado]));

            $estadoPermiso = EstadoPermiso::find($estado);
            AuditLog::dispatch('permiso', $permiso->id, 'U', 'Actualiza estado: => ('.$estadoPermiso->descripcion.')');
        }

    }

    
    public function updated($property) : void {
        if(in_array($property, ['idTipo', 'idEstado', 'search'])){
            $this->resetPage();
        }
    }

    public function render()
    {
        $user = User::find(auth()->user()->id);
        $empleado = $user->empleado;

        $permisosIds = $user->getAllPermissions()->pluck('id')->toArray();
        if (count(array_intersect($permisosIds, [1,2,3,4])) > 0) {
            $permisos = Permiso::with('empleado', 'departamento','servicio', 'tipo')
                                ->orderBy('id', 'desc')
                                ->whereHas('empleado', function($e) use ($user, $empleado){
                                    $e->search($this->search);
                                })
                                ->when(!$user->hasPermissionTo(3) && $user->hasPermissionTo(2), function($q) use ($empleado){
                                    $q->where('departamentoId', $empleado->departamentoId);
                                })
                                ->when(!$user->hasPermissionTo(3) && !$user->hasPermissionTo(2) && $user->hasPermissionTo(1), function($q) use ($empleado){
                                    $q->where('servicioId', $empleado->servicioId);
                                })
                                ->when(!empty($this->idDepartamento), function($q){
                                    $q->where('departamentoId', $this->idDepartamento);
                                })
                                ->when(!empty($this->idTipo), function($q){
                                    $q->where('tipoId', $this->idTipo);
                                })
                                ->when(!empty($this->idEstado), function($q){
                                    $q->where('estadoId', $this->idEstado);
                                })
                                ->whereBetween(DB::raw("DATE(created_at)"),[$this->startDate, $this->endDate])
                                ->paginate(10);
        }else{
            $permisos = collect();
        }

        $botonAprueba = (bool) count(array_intersect($permisosIds, [1,2,3]));
        $botonHora = in_array(4, $permisosIds);

        $departamentos = select_values('departamento_hospital', 'descripcion', [], ['descripcion', 'asc']);
        $tipos = select_values('tipo_permiso', 'descripcion', [], ['descripcion', 'asc']);
        $estados = select_values('estado_permiso', 'descripcion', [], ['descripcion', 'asc']);

        return view('livewire.permiso.solicitud', compact('permisos', 'botonAprueba', 'botonHora', 'departamentos', 'tipos', 'estados'));
    }
}
