<?php

namespace App\Interfaces\Services;

use App\Entities\User;
use App\Interfaces\RequestData\CreateUserData;

interface AuthApi
{
    public function createUser(CreateUserData $data): User;
}
