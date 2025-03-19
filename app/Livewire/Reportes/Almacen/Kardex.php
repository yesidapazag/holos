<?php

namespace App\Livewire\Reportes\Almacen;

use App\Events\AuditLog;
use App\Service\AlmacenService;
use App\Service\MovimientoService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class Kardex extends Component
{
    public $modalTitle, $modalId;
    public $fromDate, $fromTime, $toDate, $toTime;

    public $almacenes, $idAlmacen, $idProducto;
    public $movimientos, $totales;

    private AlmacenService $almacenService;
    private MovimientoService $movimientoService;

    function boot(AlmacenService $almacenService, MovimientoService $movimientoService) : void {
        $this->almacenService = $almacenService;
        $this->movimientoService = $movimientoService;
    }

    function mount() : void {
        $this->modalTitle = "Kardex";
        $this->modalId = "mdl-kardex";
        $this->resetData();

        $this->almacenes = $this->almacenService->getAlmacenWithStockControl();

    }
    function selectedProducto($idProducto) : void {
        $this->idProducto = $idProducto;
    }
    function generateReport() : void {
        if(empty($this->idAlmacen) || empty($this->idProducto)) {
            $this->dispatch('alert', ['type' => 'error', 'message' => 'Seleccione un almacén y producto']);
            return;
        }
        $from = $this->fromDate . ' ' . $this->fromTime.':00';
        $to = $this->toDate . ' ' . $this->toTime.':59';
        if($from >= $to) {
            $this->dispatch('alert', ['type' => 'error', 'message' => 'La fecha de inicio no puede ser mayor a la fecha final']);
            return;
        }
        $kardex = $this->movimientoService->kardex($this->idAlmacen, $this->idProducto, $from, $to);
        $this->movimientos = $kardex['movimientos'];
        $this->totales = $kardex['totales'];
        AuditLog::dispatch('reportes',null , 'R', 'Genera reporte kardex');
    }
    function resetData() : void {
        $this->fromDate = Carbon::now()->subDays(7)->toDateString();
        $this->fromTime = '00:00';
        $this->toDate = Carbon::now()->toDateString();
        $this->toTime = '23:59';
        $this->movimientos = [];
        $this->totales = [];
        $this->idAlmacen = "";
        $this->idProducto = "";
        $this->dispatch('selectedProducto', []);
    }

    #[On('showKardex')]
    function showModal() : void {
        $this->resetData();
        $this->dispatch('openModal', $this->modalId);
    }

    public function render()
    {
        return view('livewire.reportes.almacen.kardex');
    }
}
