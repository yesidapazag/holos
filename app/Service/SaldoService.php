<?php

namespace App\Service;

use App\Repository\SaldoRepository;
use Illuminate\Database\Eloquent\Collection;
use PhpOffice\PhpSpreadsheet\Calculation\Logical\Boolean;

class SaldoService {
    private SaldoRepository $saldoRepository;

    public function __construct(SaldoRepository $saldoRepository) {
        $this->saldoRepository = $saldoRepository;
    }

    function getSaldosByAlmacen(int $idAlmacen, bool $saldosCero) : Collection {
        return $this->saldoRepository->getSaldosByAlmacen($idAlmacen, $saldosCero);
    }
}