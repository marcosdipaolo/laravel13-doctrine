<?php

namespace App\Interfaces\Repositories;

use App\Entities\User;

interface UserRepository extends RepositoryInterface
{
    public function createUser(User $user, bool $flush = true): User;
}
