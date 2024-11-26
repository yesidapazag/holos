<?php

namespace App\Livewire\Otm;

use App\Models\Empleado;
use App\Models\OtmRegistro;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\OtmTicket;

class Listado extends Component
{
    use WithPagination;

    public $pageTitle, $modalTitle;
    public $search;
    public $crud, $user;

    public function mount(Request $request) : void {
        $this->crud = $request->attributes->get('permisos');
        $this->user = Empleado::find(auth()->user()->id);
        $this->pageTitle = "Listado de Otm's";
        $this->search = "";
    }

    public function render()
    {
        $user = User::find(auth()->user()->id);
        $empleado = $user->empleado;

        /* $permisosIds = $user->getAllPermissions()->pluck('id')->toArray();*/
        $tickets = OtmTicket::where([
                        'idPersonalAtiende' => $this->user->id,
                        'idEstadoTicket' => 3,
                        'tipoAtencion' => 'OTM'
                        ])
                        ->whereDoesntHave('otm')
                        ->get();


        $otms = OtmRegistro::paginate(10);

        return view('livewire.otm.listado', compact('otms','tickets'));
    }
}
