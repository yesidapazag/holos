<?php

namespace App\Livewire\Configuracion;

use App\Service\UpsService;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class Ups extends Component
{
    use WithPagination;

    public $tituloPagina, $tituloModal;
    public $ups;
    public $search;
    public $crud;

    private UpsService $upsService;

    function boot(UpsService $ups) : void {
        $this->upsService = $ups;
    }

    function mount(Request $request) : void {
        $this->crud = $request->attributes->get('permisos');
        $this->tituloPagina = 'Listado de Ups';
        $this->search = '';
        $this->reseteaDatos();
    }
    function reseteaDatos() : void {
        $this->ups = $this->upsService->getInstance();
    }
    function updatedSearch() : void {
        $this->resetPage();
    }
    function inicializaDatos($id = "") : void {
        if(empty($id)){
            $this->tituloModal = "Registrar Ups";
            $this->reseteaDatos();
        }else{
            $this->tituloModal = "Editar Ups";
            $this->ups = $this->upsService->findById($id);
        }
    }
    function rules() : array {
        return [
            'ups.descripcion' => 'required',
        ];
    }
    function validationAttributes() : array {
        return [
            
        ];
    }
    function muestraModal($id = "") : void {
        $this->inicializaDatos($id);
        $this->resetValidation();
        $this->dispatch('openModal');
    }
    function cierraModal(){
        $this->dispatch('closeModal');
    }
    function guardar() : void {
        $this->validate();

        $response = $this->upsService->store($this->ups);
        if($response['type'] == 'success'){
            $this->cierraModal();
        }

        $this->dispatch('alert', $response);
    }
    function eliminar($id){
        $response = $this->upsService->delete($id);
        $this->dispatch('alert', $response);
    }
    
    public function render()
    {
        $upses = $this->upsService->getPaginateData($this->search);
        return view('livewire.configuracion.ups', compact('upses'));
    }
}
