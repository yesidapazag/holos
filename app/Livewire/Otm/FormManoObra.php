<?php

namespace App\Livewire\Otm;

use App\Models\Empleado;
use App\Models\OtmManoObra;
use App\Models\Parametros;
use App\Models\Servicio;
use Illuminate\Support\Facades\DB;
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
            'costoHora' => 1,
            'total' => price(5/60)
        ];
        array_push($this->items, $item);;
    }

    public function render()
    {
        return view('livewire.otm.form-mano-obra');
    }
}
