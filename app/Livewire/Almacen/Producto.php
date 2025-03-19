<?php

namespace App\Livewire\Almacen;

use App\Events\AuditLog;
use App\Models\Empleado;
use App\Models\Producto as ProductoMdl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Producto extends Component
{
    use WithPagination;

    public $pageTitle, $modalTitle;
    public $user, $crud;
    public $search, $unidadMedida, $tipo, $idTipo, $idUnidadMedida;

    public $producto;

    function mount(Request $request) : void {
        $this->crud = $request->attributes->get('permisos');
        $this->user = Empleado::find(Auth()->user()->id);
        $this->pageTitle = 'Productos';
        $this->search = '';
        $this->unidadMedida = select_values('unidad_medida', 'descripcion', ['flag', 1], ['descripcion', 'asc']);
        $this->tipo = select_values('tipo_producto', 'descripcion', [], ['descripcion', 'asc']);

        $this->resetData();
    }
    function updatedSearch() : void {
        $this->resetPage();
    }
    function updateFil() : void {
        $this->resetPage();
    }

    function resetData() : void {
        $this->producto = new ProductoMdl();
    }
    function initData($id) : void {
        if (empty($id)) {
            $this->modalTitle = "Registrar Producto";
            $this->resetData();
        } else {
            $this->modalTitle = "Editar Producto";
            $this->producto = ProductoMdl::find($id);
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
            'producto.codigo'           => ['required','max:20','unique:producto,codigo'.(!empty($this->producto->id) ? ','.$this->producto->id : '')],
            'producto.descripcion'      => 'required',
            'producto.marca'            => 'required',
            'producto.idUnidadMedida'   => 'required',
            'producto.idTipoProducto'   => 'required',
            'producto.precio'           => 'required',
        ];

        return $rules;
    }
    function validationAttributes() : array {
        $attributes = [
            'producto.idUnidadMedida' => 'unidad medida',
            'producto.idTipoProducto' => 'tipo producto',
            'producto.descripcion' => 'nombre',
        ];
        return $attributes;
    }

    function store() : void {
        $this->validate();

        DB::beginTransaction();

        try {

            if(!is_null($this->producto->id) && $this->producto->id != ""){
                $message = "Actualizado con exito";
                $logAction = 'U';
                $logMessage = 'Actualiza producto ('.$this->producto->codigo.') '.$this->producto->descripcion;
            }else{
                $message = "Registrado con exito";
                $logAction = 'C';
                $logMessage = 'Registra producto ('.$this->producto->codigo.') '.$this->producto->descripcion;
            }

            $this->producto->save();

            $resp["type"] = 'success';
            $resp["message"] = $message;

            AuditLog::dispatch('almacen_productos', $this->producto->id, $logAction, $logMessage);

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
            $producto = ProductoMdl::find($id);

            if(is_null($producto)){
                $resp["type"] = 'error';
                $resp["message"] = 'No encontrado';
            }else{
                AuditLog::dispatch('almacen_productos', $producto->id, 'D', 'Elimina producto: ('.$producto->codigo.') '.$producto->descripcion);
                $producto->delete();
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
        $productos = ProductoMdl::with('tipo','unidadMedida')
                                    ->when(!empty($this->idTipo), function($q){
                                        $q->where('idTipoProducto', $this->idTipo);
                                    })
                                    ->when(!empty($this->idUnidadMedida), function($q){
                                        $q->where('idUnidadMedida', $this->idUnidadMedida);
                                    })
                                    ->when(!empty($this->search), function($q){
                                        $q->where('descripcion', 'like', '%'.$this->search.'%');
                                    })
                                    ->orderBy('id','desc')
                                    ->paginate(10);
                                    
        return view('livewire.almacen.producto', compact('productos'));
    }
}
