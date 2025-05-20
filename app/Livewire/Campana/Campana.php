<?php

namespace App\Livewire\Campana;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\CampanaModel;
use Illuminate\Support\Facades\DB;

class Campana extends Component
{

    use WithPagination;

    public $tituloPagina;
    public $search;

    public function moun(){
        $this->tituloPagina ="CAMPANA";
        $this->$search;
    }

    #[Layout('layouts.guest')]
    public function render()
    {
        //$cita = CampanaModel::
        //$query ="select * from Citas";
       //$datos =DB::connection('sigh')->table('Citas')->get();
       //dd($consulta);

        return view('livewire.campana.campana');
    }
}
