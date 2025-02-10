<?php

namespace App\Livewire\Reportes\Almacen;

use App\Service\AlmacenService;
use App\Service\SaldoService;
use Livewire\Attributes\On;
use Livewire\Component;

class Saldos extends Component
{
    public $modalTitle, $modalId;
    public $almacenes, $idAlmacen, $saldosCero;
    private SaldoService $saldoService;
    private AlmacenService $almacenService;

    public $saldos;

    function boot(SaldoService $saldoService, AlmacenService $almacenService) : void {
        $this->almacenService = $almacenService;
        $this->saldoService = $saldoService;
    }

    function mount() : void {
        $this->modalTitle = "Saldos";
        $this->modalId = "mdl-saldos";
        $this->idAlmacen = "";
        $this->almacenes = $this->almacenService->getAlmacenWithStockControl();
        $this->resetDatas();
    }
    function resetDatas() : void {
        $this->saldos = [];
        $this->idAlmacen = "";
        $this->saldosCero = true;
    }

    #[On('showSaldos')]
    function showModal() : void {
        $this->resetDatas();
        $this->dispatch('openModal', $this->modalId);
    }
    function showSaldos() : void {
        if(empty($this->idAlmacen)) {
            $this->dispatch('alert', ['type' => 'error', 'message' => 'Seleccione un almacén']);
        }else{
            $this->saldos = $this->saldoService->getSaldosByAlmacen($this->idAlmacen, $this->saldosCero);
        }
    }
    public function render()
    {
        return view('livewire.reportes.almacen.saldos');
    }
}
