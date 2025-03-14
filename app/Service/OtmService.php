<?php

namespace App\Service;

use App\Models\OtmRegistro;
use App\Models\User;
use App\Repository\OtmRepository;
use App\Repository\UserRepository;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class OtmService{

    protected $otmRepository;
    protected $userRepository;

    public function __construct(OtmRepository $repository, UserRepository $user)
    {
        $this->otmRepository = $repository;
        $this->userRepository = $user;
    }
    function getOtmPagination($employeeId, $filServicioId, $search, $from, $to) : LengthAwarePaginator {

        $userId = Auth()->user()->id;
        $user = $this->userRepository->findById($userId);

        $esAdmin = $user->hasRole('Administrador');
        $esJefeServicio = $user->hasRole('Jefe Servicio');
        
        return $this->otmRepository->getOtmPagination($esJefeServicio, $esAdmin, $employeeId, $filServicioId, $search, $from, $to);
    }
    function getOtmForRegistro($id) : OtmRegistro {
        $otm = $this->otmRepository->findById($id);
        $otm->fechaInicio = Carbon::createFromFormat('Y-m-d H:i:s', $otm->fechaInicio)->format('Y-m-d\TH:i');
        $otm->fechaFin = Carbon::createFromFormat('Y-m-d H:i:s', $otm->fechaFin)->format('Y-m-d\TH:i');
        $otm->esFinalizado = $otm->esFinalizado == 1 ? true : false;

        $otm->productos = $otm->productos->map(function($item){
            $item->codigo = $item->producto?->codigo;
            $item->nombre = $item->producto?->descripcion;
            $item->conversiones = $item->producto?->conversiones;
            $item->tiposUnidad = array_merge([$item->producto?->idUnidadMedida], $item->producto?->conversiones->pluck('idUnidadOrigen')->toArray());
            return $item;
        });
        return $otm;
    }
    function getNext(int $servicioId) : int {
        $otm = OtmRegistro::where('idServAtiende', $servicioId)->orderBy('numero', 'desc')->first();

        return is_null($otm) ? 1 : $otm->numero + 1;
    }
    function getEmptyOtmFromTicket($ticket) : OtmRegistro {
        $otm = $this->otmRepository->createModelInstance();
        
        $otm->fecha                 = date('Y-m-d');
        $otm->idSolicita            = $ticket->idSolicita;
        $otm->idServSolicita        = $ticket->idServicio;
        $otm->fechaSolicita         = date('Y-m-d H:i', strtotime($ticket->fechaCreacion));
        $otm->idServAtiende         = $ticket->idServicioAtiende;
        $otm->numero                = $this->getNext($ticket->idServicioAtiende);
        $otm->descripcionProblema   = $ticket->detalleProblema;
        $otm->idTicket              = $ticket->id;
        $otm->esFinalizado          = true;
        $otm->costoManoObra         = 0;
        $otm->costoMateriales       = 0;
        $otm->costoOtros            = 0;
        $otm->costoTotal            = 0;

        return $otm;
    }
}