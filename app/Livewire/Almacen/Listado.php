<?php

namespace App\Livewire\Almacen;

use App\Models\Almacen;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Listado extends Component
{
    use WithPagination;

    public $pageTitle, $modalTitle;
    public $user, $crud;
    public $search;

    public $almacen;

    function mount(Request $request) : void {
        $this->crud = $request->attributes->get('permisos');
        $this->user = Empleado::find(Auth()->user()->id);
        $this->pageTitle = 'Almacenes';
        $this->search = '';

        $this->resetData();
    }
    function updatedSearch() : void {
        $this->resetPage();
    }

    function resetData() : void {
        $this->almacen = new Almacen();
    }
    function initData($id) : void {
        if (empty($id)) {
            $this->modalTitle = "Registrar Almacen";
            $this->resetData();
        } else {
            $this->modalTitle = "Editar Almacen";
            $this->almacen = Almacen::find($id);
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
        $rules = [
            'almacen.descripcion' => ['required','max:20','unique:almacen,descripcion'.(!empty($this->almacen->id) ? ','.$this->almacen->id : '')],
            'almacen.esActivo'     => 'required',
        ];

        return $rules;
    }

    function store() : void {
        $this->validate();

        DB::beginTransaction();

        try {

            if(!is_null($this->almacen->id) && $this->almacen->id != ""){
                $message = "Actualizado con exito";
            }else{
                $message = "Registrado con exito";
            }

            $this->almacen->save();

            $resp["type"] = 'success';
            $resp["message"] = $message;

            DB::commit();
            
            $this->hideModal();
        } catch (\Exception $e) {
            DB::rollback();
            $resp["type"] = 'error';
            $resp["message"] = 'No se pudo guardar los datos'. $e->getMessage();
        }
        $this->dispatch('alert', $resp);
    }
    function eliminar($id){
        DB::beginTransaction();

        try {
            $almacen = Almacen::find($id);

            if(is_null($almacen)){
                $resp["type"] = 'error';
                $resp["message"] = 'No encontrado';
            }else{
                $almacen->delete();
                $resp["type"] = 'success';
                $resp["message"] = 'Eliminado con exito';
            }
            DB::commit();

        } catch (\Exception $e) {
            DB::rollback();
            $resp["type"] = 'error';
            $resp["message"] = 'No se pudo eliminar';
        }
        $this->dispatch('alert', $resp);        
    }
    public function render()
    {
        $almacenes = Almacen::when(!empty($this->search), function($q){
                                    $q->where('descripcion', 'like', '%'.$this->search.'%');
                                })
                                ->orderBy('id','desc')
                                ->paginate(10);
        return view('livewire.almacen.listado', compact('almacenes'));
    }
}
