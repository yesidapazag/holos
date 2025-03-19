<?php

namespace App\Service;

use App\Events\AuditLog;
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
                $logAction = 'U';
                $logMessage = 'Actualiza ticket nro: '.$ticket->numero;
            }else{
                $message = "Registrado con exito";
                $logAction = 'C';
                $ticket->idSolicita = $employee->id;
                $ticket->idServicio = $employee->servicioId;
                $ticket->idEstadoTicket = 1; //1 por defecto para pendiente
                $ticket->fechaCreacion = now();
                $ticket->numero = $this->getNextNumber();
                $logMessage = 'Registra ticket nro: '.$ticket->numero;

            }
            $ticket->save();

            $resp["type"] = 'success';
            $resp["message"] = $message;
            
            AuditLog::dispatch('ticket', $ticket->id, $logAction, $logMessage);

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
            AuditLog::dispatch('ticket', $ticket->id, 'U', 'Asigna tipo de atencion a ticket: '.$ticket->numero.' ('.$tipo.')');
        }else{
            $resp['type'] = 'erro';
            $resp['message'] = 'No es posible actualizar';
        }
        return $resp;
    }
}