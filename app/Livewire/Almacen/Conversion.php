<?php

namespace App\Livewire\Almacen;

use App\Service\ConversionService;
use App\Service\ProductoService;
use App\Service\UserService;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class Conversion extends Component
{
    use WithPagination;

    public $pageTitle, $modalTitle = "";
    public $user, $crud;
    public $search, $unidadMedida, $tipo, $idTipo, $idUnidadMedida;
    public $unidadesMedida;

    public $conversion;

    private UserService $userService;
    private ConversionService $conversionService;
    private ProductoService $productoService;

    function boot(UserService $userService, ConversionService $conversionService, ProductoService $productoService) : void {
        $this->userService = $userService;
        $this->conversionService = $conversionService;
        $this->productoService = $productoService;
    }
    

    function mount(Request $request) : void {
        $this->crud = $request->attributes->get('permisos');
        $this->pageTitle = 'Conversiones';
        $this->search = "";
        $this->unidadesMedida = select_values('unidad_medida','descripcion',[],['descripcion', 'asc']);

        $this->resetData();
    }
    function updatedSearch() : void {
        $this->resetPage();
    }

    function resetData() : void {
        $this->conversion = $this->conversionService->getInstance();
    }
    function initData($id) : void {
        if (empty($id)) {
            $this->modalTitle = "Registrar Conversion";
            $this->resetData();
        } else {
            $this->modalTitle = "Editar Conversión";
            $this->conversion = $this->conversionService->getById($id);
            $producto = $this->productoService->getProductById($this->conversion->idProducto);
            $this->dispatch('selectedEquipo', $producto);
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
        return [
            'conversion.idProducto' => 'required',
            'conversion.idUnidadOrigen' => 'required',
            'conversion.idUnidadDestino' => 'required',
            'conversion.factor' => 'required|numeric',
        ];
    }
    function validationAttributes() : array {
        $attributes = [
            'conversion.idProducto' => 'producto',
            'conversion.idUnidadOrigen' => 'unidad origen',
            'conversion.idUnidadDestino' => 'unidad destino',
        ];
        return $attributes;
    }
    function selectedProducto($data) {
        $this->conversion->idProducto = $data['id'];
        $this->conversion->idUnidadDestino = $data['idUnidadMedida'];
    }
    function store() : void {
        $this->validate();
        $resp = $this->conversionService->store($this->conversion);
        if($resp['type'] == 'success'){
            $this->hideModal();
            $this->resetData();
        }
        $this->dispatch('alert', $resp);
    }

    public function render()
    {
        $conversiones = $this->conversionService->listPagination($this->search);
        return view('livewire.almacen.conversion', compact('conversiones'));
    }
}
