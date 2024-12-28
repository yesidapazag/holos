<?php

namespace App\Repository;

use App\Models\OtmTicket;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserRepository{
    protected $model;

    public function __construct(User $user)
    {
        $this->model = $user;
    }
    function findById(int $userId) : User {
        return $this->model::with('empleado')->find($userId);
    }
}