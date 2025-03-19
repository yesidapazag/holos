<?php

namespace App\Livewire\Administracion;

use App\Models\Almacen as AlmacenMdl;
use App\Models\Empleado;
use App\Service\AlmacenService;
use App\Service\EmpleadoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Almacen extends Component
{
    use WithPagination;

    public $pageTitle, $modalTitle;
    public $empleado, $crud;
    public $search;

    public $servicios;

    public $almacen;

    //
    private EmpleadoService $empleadoService;
    private AlmacenService $almacenService;

    function boot(EmpleadoService $empleadoService, AlmacenService $almacenService) : void {
        $this->empleadoService = $empleadoService;
        $this->almacenService = $almacenService;
    }
    function mount(Request $request) : void {
        $this->crud = $request->attributes->get('permisos');
        $this->empleado = $this->empleadoService->getCurrentEmployee();

        $this->pageTitle = 'Almacenes';
        $this->servicios = select_values('servicio', 'descripcion', [], ['descripcion', 'asc']);
        $this->search = '';

        $this->resetData();
    }
    function updatedSearch() : void {
        $this->resetPage();
    }

    function resetData() : void {
        $this->almacen = $this->almacenService->getIntance();
        $this->almacen->esActivo = true;
    }
    function initData($id) : void {
        if (empty($id)) {
            $this->modalTitle = "Registrar Almacen";
            $this->resetData();
        } else {
            $this->modalTitle = "Editar Almacen";
            $this->almacen = $this->almacenService->findById($id);
            $this->almacen->esActivo = $this->almacen->esActivo === 1 ? true: false;
            $this->almacen->saldos = $this->almacen->saldos === 1 ? true: false;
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
            'almacen.descripcion'   => ['required','max:100','unique:almacen,descripcion'.(!empty($this->almacen->id) ? ','.$this->almacen->id : '')],
            'almacen.idServicio'    => '',
            'almacen.esActivo'      => 'required',
            'almacen.saldos'        => '',
        ];

        return $rules;
    }

    function store() : void {
        $this->validate();

        $resp = $this->almacenService->store($this->almacen);

        if($resp['type'] == 'success') $this->hideModal();

        $this->dispatch('alert', $resp);
    }
    function eliminar($id){
        $this->dispatch('alert', $this->almacenService->delete($id));
    }
    public function render()
    {
        $almacenes = $this->almacenService->listPaginate($this->search);
        return view('livewire.administracion.almacen', compact('almacenes'));
    }
}
