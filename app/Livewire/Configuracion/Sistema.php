<?php

namespace App\Livewire\Configuracion;

use App\Models\Sistema as ModelsSistema;
use App\Repository\ServicioRepository;
use App\Service\EmpleadoService;
use App\Service\ServicioService;
use App\Service\SistemaService;
use App\Service\UserService;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class Sistema extends Component
{
    use WithPagination;

    public $tituloPagina, $tituloModal;
    public ModelsSistema $sistema;
    public $search, $idServicio, $servicios;
    public $crud;
    public $user;

    private SistemaService $sistemaService;
    private ServicioService $servicioService;
    private UserService $userService;

    function boot(SistemaService $sistema, ServicioService $servicio, UserService $user) : void {
        $this->sistemaService = $sistema;
        $this->servicioService = $servicio;
        $this->userService = $user;
    }
    function mount(Request $request) : void {
        $this->crud = $request->attributes->get('permisos');
        $this->tituloPagina = 'Sistemas';
        $this->search = $this->idServicio = '';
        $this->servicios = select_values('servicio', 'descripcion', ['realizaOtm', 1], ['descripcion', 'asc']);

        $this->user = $this->userService->getCurrentUser();
        if(in_array($this->user->empleado->servicioId, $this->servicioService->getIdsServicesOtm()))
            $this->idServicio = $this->user->empleado->servicioId;

        $this->reseteaDatos();
    }
    function updated($attribute, $value) : void {
        if(in_array($attribute, ['search','idServicio']))
            $this->resetPage();
    }
    function reseteaDatos() : void {
        $this->sistema = $this->sistemaService->getInstance();
        if(in_array($this->user->empleado->servicioId, $this->servicioService->getIdsServicesOtm()))
            $this->sistema->idServicio = $this->user->empleado->servicioId;
    }
    function inicializaDatos($id = "") : void {
        if(empty($id)){
            $this->tituloModal = "Registrar Sistema (OTM)";
            $this->reseteaDatos();
        }else{
            $this->tituloModal = "Editar Sistema";
            $this->sistema = $this->sistemaService->findById($id);
        }
    }
    function rules() : array {
        return [
            'sistema.descripcion' => 'required',
            'sistema.idServicio' => 'required',
        ];
    }
    function validationAttributes() : array {
        return [
            'sistema.idServicio' => 'servicio',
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

        $response = $this->sistemaService->store($this->sistema);
        if($response['type'] == 'success'){
            $this->cierraModal();
        }

        $this->dispatch('alert', $response);
    }
    function eliminar($id){
        $response = $this->sistemaService->delete($id);
        $this->dispatch('alert', $response);
    }
    
    public function render()
    {
        $sistemas = $this->sistemaService->getPaginateData(search: $this->search, idServicio: $this->idServicio);
        return view('livewire.configuracion.sistema', compact('sistemas'));
    }
}
