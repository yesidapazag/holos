<?php

namespace App\Livewire\Configuracion;

use App\Models\Sistema as ModelsSistema;
use App\Service\SistemaService;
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
    private SistemaService $sistemaService;

    function boot(SistemaService $sistema) : void {
        $this->sistemaService = $sistema;
    }
    function mount(Request $request) : void {
        $this->crud = $request->attributes->get('permisos');
        $this->tituloPagina = 'Sistemas';
        $this->search = $this->idServicio = '';
        $this->servicios = select_values('servicio', 'descripcion', ['realizaOtm', 1], ['descripcion', 'asc']);

        $this->reseteaDatos();
    }
    
    public function render()
    {
        return view('livewire.configuracion.sistema');
    }
}
