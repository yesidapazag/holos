<?php

namespace App\Service;

use App\Models\User;
use App\Repository\UserRepository;
use Illuminate\Database\Eloquent\Collection;

class UserService{

    protected $userRepository;

    public function __construct(UserRepository $repository)
    {
        $this->userRepository = $repository;
    }
    function getCurrentUser() : User {
        $userId = Auth()->user()->id;
        return $this->userRepository->findById($userId);
    }
}