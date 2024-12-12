<?php

namespace App\Service;

use App\Models\User;
use App\Repository\OtmRepository;
use App\Repository\UserRepository;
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
}