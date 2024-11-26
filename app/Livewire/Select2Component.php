<?php

namespace App\Livewire;

use Livewire\Component;

class Select2Component extends Component
{
    public $datas; // Lista de empleados que se mostrarán en el select2
    public $selectedItem; // Valor seleccionado del empleado
    public $index;

    public function render()
    {
        return view('livewire.select2-component');
    }
}
