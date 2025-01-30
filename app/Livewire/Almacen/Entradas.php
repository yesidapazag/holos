<?php

namespace App\Livewire\Almacen;

use Illuminate\Http\Request;
use Livewire\Component;

class Entradas extends Component
{
    public $crud;
    
    function mount(Request $request) : void {
        $this->crud = $request->attributes->get('permisos');
    }
    public function render()
    {
        return view('livewire.almacen.entradas');
    }
}
