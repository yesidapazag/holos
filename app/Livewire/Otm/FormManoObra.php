<?php

namespace App\Livewire\Otm;

use App\Models\Empleado;
use App\Models\OtmManoObra;
use App\Models\Parametros;
use App\Models\Servicio;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class FormManoObra extends Component
{
    public $moIng, $moTec;
    public $items;
    public $empleados;

    function mount() : void {
        $parametros = Parametros::all();
        $this->moIng = floatval($parametros->where('id',5)->first()->valor);
        $this->moTec = floatval($parametros->where('id',6)->first()->valor);
        $this->empleados = $this->getEmpleadosOtm();
        
        $this->resetData();
        $this->addItem();
    }
    function getEmpleadosOtm() : array {
        $serviciosOtm = Servicio::where('realizaOtm', 1)->pluck('id')->toArray();
        $empleados = Empleado::whereIn('servicioId', $serviciosOtm)
                                ->orderBy('apellidoPaterno')
                                ->orderBy('apellidoMaterno')
                                ->orderBy('nombres')
                                ->get()->map(function($q){
                                    return [
                                        'id' => $q->id,
                                        'text' => $q->apellidoPaterno.' '.$q->apellidoMaterno.', '.$q->nombres
                                    ];
                                })->toArray();
        return $empleados;
    }
    function resetData() : void {
        $this->items = [];
    }
    function updateRow($index) : void {
        $item = $this->items[$index];

        $costoHora = $item['costoHora'];
        $horas = abs($item['horas']);
        $minutos = $item['minutos'];
        $total = 0;
        
        $horasTrabajadasDecimal = intval($horas) + (intval($minutos) / 60);
        $total = $costoHora * $horasTrabajadasDecimal;

        $this->items[$index]['horas'] = $horas;
        $this->items[$index]['total'] = price($total);
        $this->items[$index]['costoHora'] = price($costoHora);
    }
    function addItem() : void {
        $item = [
            'idOtm' => null,
            'idPersonal' => null,
            'horas' => 0,
            'minutos' => 5,
            'costoHora' => 0,
            'total' => 0
        ];
        array_push($this->items, $item);
        $this->dispatch('initSelect2items', count($this->items));

    }
    function deleteItem($index) : void {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
        $this->dispatch('initSelect2items', count($this->items));
    }
    #[On('get-datas')]
    function sendDatas(){
        $this->dispatch('envia-datos-form', datas: $this->items)->to('otm.form-otm');
    }
    function selectedEmpleado($idPersonal, $index) : void {
        $empleado = Empleado::with('cargo')->find($idPersonal);
        $this->items[$index]['idPersonal'] = $idPersonal;
        $this->items[$index]['costoHora'] = $empleado->cargo->otmCargo == 'ESPECIALISTA' ? $this->moIng : $this->moTec;
        $this->updateRow($index);
    }

    public function render()
    {
        return view('livewire.otm.form-mano-obra');
    }
}
