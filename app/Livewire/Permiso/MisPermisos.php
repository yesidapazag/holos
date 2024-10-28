<?php

namespace App\Livewire\Permiso;

use App\Models\Permiso;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class MisPermisos extends Component
{
    use WithPagination;

    public $tituloPagina, $search, $startDate, $endDate;
    public $idTipo, $idEstado;

    function mount() : void {
        $this->tituloPagina = "Mis permisos";
        $this->search = $this->idTipo = $this->idEstado = '';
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
    public function updated($property) : void {
        if(in_array($property, ['idTipo', 'idEstado', 'search'])){
            $this->resetPage();
        }
    }
    public function render()
    {
        $empleado = auth()->user()->empleado;

        $permisos = Permiso::with('empleado.departamento','empleado.servicio', 'tipo', 'autoriza')
                            ->where('empleadoId', $empleado->id)
                            ->when(!empty($this->idTipo), function($q){
                                $q->where('tipoId', $this->idTipo);
                            })
                            ->when(!empty($this->idEstado), function($q){
                                $q->where('estadoId', $this->idEstado);
                            })
                            ->whereBetween(DB::raw("DATE(fechaHoraSalida)"),[$this->startDate, $this->endDate])
                            ->orderBy('id', 'desc')
                            ->paginate(10);

        $tipos = select_values('tipo_permiso', 'descripcion', [], ['descripcion', 'asc']);
        $estados = select_values('estado_permiso', 'descripcion', [], ['descripcion', 'asc']);
        
        return view('livewire.permiso.mis-permisos', compact('permisos', 'tipos', 'estados'));
    }
}
