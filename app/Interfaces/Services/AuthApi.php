<?php

namespace App\Interfaces\Services;

use App\Entities\User;
use App\Interfaces\RequestData\CreateUserData;
use App\Interfaces\RequestData\LoginData;

interface AuthApi
{
    public function createUser(CreateUserData $data): User;

    public function loginUser(LoginData $data): string;
}
