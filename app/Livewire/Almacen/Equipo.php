<?php

namespace App\Livewire\Almacen;

use App\Events\AuditLog;
use App\Models\Equipo as EquipoMld;
use App\Models\User;
use App\Service\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Equipo extends Component
{
    use WithPagination;

    public $modaltitle;
    public $pageTitle;
    public $search, $filServicioId;
    public $tiposEquipo, $ambientes, $sectores, $pisos, $servicios, $ups, $sistemas;
    public $crud;
    public $employee, $esAdmin = false;
    public EquipoMld $equipo;

    private UserService $userService;

    function boot(UserService $user) : void {
        $this->userService = $user;
    }

    function mount(Request $request) : void {
        $this->crud = $request->attributes->get('permisos');
        
        $this->pageTitle = "Listado de Equipos";

        $user = $this->userService->getCurrentUser();
        $this->esAdmin = $esAdmin = $user->hasRole('Administrador');

        $this->employee = $user->empleado;

        $this->tiposEquipo  = select_values('tipo_equipos', 'descripcion', [], ['descripcion', 'asc']);
        $this->ambientes    = select_values('ambientes', 'descripcion', [], ['descripcion', 'asc']);
        $this->sectores     = select_values('sector', 'descripcion', [], ['descripcion', 'asc']);
        $this->pisos        = select_values('piso', 'descripcion', [], ['descripcion', 'asc']);
        $this->ups          = select_values('ups', 'descripcion', [], ['descripcion', 'asc']);
        $this->sistemas     = [];

        $this->resetData();

        $this->servicios = [];
        if($esAdmin){
            $this->servicios = select_values('servicio', 'descripcion', ['realizaOtm', 1], ['descripcion', 'asc']);
        }
    }
    
    function resetData() : void {
        $this->equipo = new EquipoMld();
        if(!$this->esAdmin){
            $this->equipo->idServicio = $this->employee->servicioId;
            $this->updatedEquipoIdServicio();
        }

        $this->equipo->esActivo = true;
        $this->equipo->esProyecto = true;
    }
    function initData($id) : void {
        if (empty($id)) {
            $this->modaltitle = "Registrar Equipo";
            $this->resetData();
        } else {
            $this->modaltitle = "Editar Equipo";
            $this->equipo = EquipoMld::find($id);
            $this->equipo->esActivo = $this->equipo->esActivo == 1 ? true : false;
            $this->equipo->esProyecto = $this->equipo->esProyecto == 1 ? true : false;
        }
        
    }

    function updatedEquipoIdServicio() : void {
        $this->sistemas = select_values('sistema', 'descripcion', ['idServicio', $this->equipo->idServicio], ['descripcion', 'asc']);
        $this->equipo->idSistema = "";
    }
    function updated($attribute, $value) : void {
        
        if(in_array($attribute, ['search', 'filServicioId']))
            $this->resetPage();
    }

    function showModal($id = "") : void {
        $this->initData($id);
        $this->resetValidation();
        $this->dispatch('openModal');
    }
    function hideModal(){
        $this->dispatch('closeModal');
    }
    function rules() : array {
        $rules = [
            'equipo.denominacion'   => 'required',
            'equipo.marca'          => 'required',
            'equipo.modelo'         => 'required',
            'equipo.serie'          => 'required',
            'equipo.codPatrimonial' => 'required|unique:equipo,codPatrimonial,'.$this->equipo->id,
            'equipo.ubicFisica'     => 'required',
            'equipo.idServicio'     => 'required',
            'equipo.idSistema'      => '',
            'equipo.idTipoEquipo'   => '',
            'equipo.idAmbiente'     => '',
            'equipo.idSector'       => '',
            'equipo.idPiso'         => '',
            'equipo.idUps'          => '',
            'equipo.esActivo'       => '',
            'equipo.esProyecto'     => '',
        ];

        return $rules;
    }

    function validationAttributes() : array {
        $attributes = [
            'equipo.idServicio' => 'servicio',
            'equipo.idTipoEquipo' => 'tipo equipo',
        ];

        return $attributes;
    }

    function store() : void {
        $this->validate();

        DB::beginTransaction();

        try {

            if(!is_null($this->equipo->id) && $this->equipo->id != ""){
                $message = "Actualizado con exito";
                $logAction = 'U';
                $logMessage = 'Actualiza equipo '.$this->equipo->denominacion;
            }else{
                $message = "Registrado con exito";
                $logAction = 'C';
                $logMessage = 'Registra equipo '.$this->equipo->denominacion;
                if(empty($this->equipo->idServicio))
                    $this->equipo->idServicio = $this->employee->servicioId;
                
            }
            $this->equipo->idAmbiente   = $this->equipo->idAmbiente ?: null;
            $this->equipo->idSector     = $this->equipo->idSector ?: null;
            $this->equipo->idPiso       = $this->equipo->idPiso ?: null;
            $this->equipo->idTipoEquipo = $this->equipo->idTipoEquipo ?: null;
            $this->equipo->idUps        = $this->equipo->idUps ?: null;
            $this->equipo->idSistema    = $this->equipo->idSistema ?: null;
            $this->equipo->esActivo     = $this->equipo->esActivo ? 1 : 0;
            $this->equipo->esProyecto   = $this->equipo->esProyecto ? 1 : 0;

            $this->equipo->save();

            $resp["type"] = 'success';
            $resp["message"] = $message;

            AuditLog::dispatch('almacen_equipos', $this->equipo->id, $logAction, $logMessage);

            DB::commit();
            
            $this->hideModal();
        } catch (\Exception $e) {
            DB::rollback();
            $resp["type"] = 'error';
            $resp["message"] = 'No se pudo guardar los datos'. $e->getMessage();
        }
        $this->dispatch('alert', $resp);
    }

    function eliminar($id){
        DB::beginTransaction();

        try {
            $equipo = EquipoMld::find($id);

            if(is_null($equipo)){
                $resp["type"] = 'error';
                $resp["message"] = 'No encontrado';
            }else{
                AuditLog::dispatch('almacen_equipos', $this->equipo->id, 'D', 'Elimina equipo: '.$equipo->denominacion);
                $equipo->delete();
                $resp["type"] = 'success';
                $resp["message"] = 'Eliminado con exito';
            }
            DB::commit();

        } catch (\Exception $e) {
            DB::rollback();
            $resp["type"] = 'error';
            $resp["message"] = 'No se pudo eliminar';
        }
        $this->dispatch('alert', $resp);        
    }


    
    public function render()
    {
        $user = User::find(Auth()->user()->id);
        $esAdmin = $user->hasRole('Administrador');
        $esJefeDepartamento = $user->hasRole('Jefe departamento');

        $equipos = EquipoMld::when(!$esAdmin && !$esJefeDepartamento, function($q){
                                $q->where('idServicio', $this->employee->servicioId);
                            })
                            ->when(!empty($this->search), function($q) {
                                $q->search($this->search);
                            })
                            ->when(!empty($this->filServicioId), function($q){
                                $q->where('idServicio', $this->filServicioId);
                            })
                            ->where('esActivo', 1)
                            ->orderBy('id', 'desc')
                            ->paginate(10);

        return view('livewire.almacen.equipo', compact('equipos','esAdmin','esJefeDepartamento'));
    }
}
