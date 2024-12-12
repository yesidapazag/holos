<?php

namespace App\Service;

use App\Repository\EmpleadoRepository;
use App\Repository\TicketRepository;
use Illuminate\Database\Eloquent\Collection;

class TicketService{

    protected $ticketRepository;

    public function __construct(TicketRepository $repository)
    {
        $this->ticketRepository = $repository;
    }
    function getTicketOtmByEmployee($employeeId){
        return $this->ticketRepository->getTicketOtmByEmployee($employeeId);
    }
}