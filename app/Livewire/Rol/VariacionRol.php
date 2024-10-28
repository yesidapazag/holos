<?php

namespace App\Livewire\Rol;

use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class VariacionRol extends Component
{
    use WithPagination;
    public $tituloPagina;
    public $crud;

    public function mount(Request $request)
    {
        $this->crud = $request->attributes->get('permisos');
        $this->tituloPagina = "Solicitud de variacion de rol de trabajo";
    }


    public function render()
    {
        return view('livewire.rol.variacion-rol');
    }
}
