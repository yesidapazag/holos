<?php

namespace App\Livewire\Almacen;

use App\Models\DepartamentoHospital;
use App\Models\Empleado;
use App\Models\Equipo as EquipoMld;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

use function Laravel\Prompts\select;

class Equipo extends Component
{
    use WithPagination;

    public $modaltitle;
    public $pageTitle;
    public $search, $filServicioId;
    public $tiposEquipo, $ambientes, $sectores, $pisos, $servicios;
    public $crud;
    public $user, $esAdmin = false;
    public EquipoMld $equipo;

    function mount(Request $request) : void {
        $this->crud = $request->attributes->get('permisos');
        $this->user = Empleado::find(Auth()->user()->id);
        $this->pageTitle = "Listado de Equipos";

        $user = User::find(Auth()->user()->id);
        $this->esAdmin = $esAdmin = $user->hasRole('Administrador');

        $this->tiposEquipo = select_values('tipo_equipos', 'descripcion', [], ['descripcion', 'asc']);
        $this->ambientes = select_values('ambientes', 'descripcion', [], ['descripcion', 'asc']);
        $this->sectores = select_values('sector', 'descripcion', [], ['descripcion', 'asc']);
        $this->pisos = select_values('piso', 'descripcion', [], ['descripcion', 'asc']);
        
        $this->resetData();

        $this->servicios = [];
        if($esAdmin){
            $this->servicios = select_values('servicio', 'descripcion', ['realizaOtm', 1], ['descripcion', 'asc']);
        }
    }
    function initServicioForm($esAdmin, $esJefeDepartamento) : array {
        $servicios = [];
        if($esAdmin){
            $departamentosOtmIds = DepartamentoHospital::pluck('id')->toArray();
            $servs = Servicio::whereIn('departamentoId', $departamentosOtmIds)->orderBy('descripcion')->get();
            foreach ($servs as $item) {
                $servicios[$item->id] = $item->descripcion;
            }
        }else if($esJefeDepartamento){
            $servicios = select_values('servicio', 'descripcion', ['departamentoId', $this->user->departamentoId], ['descripcion', 'asc']);
        }else{
            $servicios = select_values('servicio', 'descripcion', ['id', $this->user->servicioId], ['descripcion', 'asc']);
        }

        return $servicios;
    }

    function resetData() : void {
        $this->equipo = new EquipoMld();
        if(!$this->esAdmin)
            $this->equipo->idServicio = $this->user->servicioId;
    }
    function initData($id) : void {
        if (empty($id)) {
            $this->modaltitle = "Registrar Equipo";
            $this->resetData();
        } else {
            $this->modaltitle = "Editar Equipo";
            $this->equipo = EquipoMld::find($id);
        }
        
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
            'equipo.codPatrimonial' => 'required',
            'equipo.idServicio'     => 'required',
            'equipo.idTipoEquipo'   => 'required',
            'equipo.idAmbiente'     => '',
            'equipo.idSector'       => '',
            'equipo.idPiso'         => '',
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
            }else{
                $message = "Registrado con exito";
                if(empty($this->equipo->idServicio))
                    $this->equipo->idServicio = $this->user->servicioId;
                
            }
            $this->equipo->idAmbiente = $this->equipo->idAmbiente == "" ? null : $this->equipo->idAmbiente;
            $this->equipo->idSector = $this->equipo->idSector == "" ? null : $this->equipo->idSector;
            $this->equipo->idPiso = $this->equipo->idPiso == "" ? null : $this->equipo->idPiso;



            $this->equipo->save();

            $resp["type"] = 'success';
            $resp["message"] = $message;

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
                                $q->where('idServicio', $this->user->servicioId);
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
