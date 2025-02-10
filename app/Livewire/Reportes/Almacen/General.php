<?php

namespace App\Livewire\Reportes\Almacen;

use Livewire\Component;

class General extends Component
{
    public $pageTitle;

    function mount() : void {
        $this->pageTitle = "Reporte General de Almacén";
    }

    public function render()
    {
        return view('livewire.reportes.almacen.general');
    }
}
