<?php

namespace App\Repository;

use App\Models\OtmTicket;
use Illuminate\Database\Eloquent\Collection;

class TicketRepository{
    protected $model;

    public function __construct(OtmTicket $ticket)
    {
        $this->model = $ticket;
    }
    function getTicketOtmByEmployee($employeeId) : Collection {
        return $this->model::where([
                                    'idPersonalAtiende' => $employeeId,
                                    'idEstadoTicket' => 3,
                                    'tipoAtencion' => 'OTM'
                                ])
                                ->whereDoesntHave('otm')
                                ->get();
    }
}