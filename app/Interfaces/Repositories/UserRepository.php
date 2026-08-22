<?php

namespace App\Interfaces\Repositories;

use App\Entities\User;

interface UserRepository
{
    public function createUser(User $user, bool $flush = true): User;
}
