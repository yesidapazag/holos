<?php

namespace App\Service;

use App\Models\OtmTicket;
use App\Repository\EmpleadoRepository;
use App\Repository\TicketRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class TicketService{

    protected $ticketRepository;

    public function __construct(TicketRepository $repository)
    {
        $this->ticketRepository = $repository;
    }
    function findById(int $id) : OtmTicket | null {
        return $this->ticketRepository->findById($id);
    }
    function getInstance() : OtmTicket {
        return $this->ticketRepository->getInstance();
    }
    function getTicketOtmByEmployee($employeeId){
        return $this->ticketRepository->getTicketOtmByEmployee($employeeId);
    }
    function getNextNumber() : int {
        $max = $this->ticketRepository->getLastTicket();

        return is_null($max) ? 1 : $max->numero + 1;
    }
    function store($ticket, $employee = null) : array {
        DB::beginTransaction();
    
        try {

            if(!is_null($ticket->id) && $ticket->id != ""){
                $message = "Actualizado con exito";
            }else{
                $message = "Registrado con exito";
                $ticket->idSolicita = $employee->id;
                $ticket->idServicio = $employee->servicioId;
                $ticket->idEstadoTicket = 1; //1 por defecto para pendiente
                $ticket->fechaCreacion = now();
                $ticket->numero = $this->getNextNumber();

            }
            $ticket->save();

            $resp["type"] = 'success';
            $resp["message"] = $message;

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $resp["type"] = 'error';
            $resp["message"] = 'No se pudo guardar los datos'. $e->getMessage();
        }
        return $resp;
    }
    function setTipo ($id, $tipo) : array {
        $ticket = $this->ticketRepository->findById($id);
        if($ticket->idEstadoTicket == 2){
            $ticket->tipoAtencion = $tipo;
            $ticket->idEstadoTicket = 3;
            $ticket->save();
            $resp['type'] = 'success';
        }else{
            $resp['type'] = 'erro';
            $resp['message'] = 'No es posible actualizar';
        }
        return $resp;
    }
}