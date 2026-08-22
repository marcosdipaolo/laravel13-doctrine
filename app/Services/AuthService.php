<?php

namespace App\Services;

use App\Entities\User;
use App\Interfaces\Repositories\UserRepository;
use App\Interfaces\RequestData\CreateUserData;
use App\Interfaces\Services\AuthApi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService implements AuthApi
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function createUser(CreateUserData $data): User
    {
        $user = new User;
        $user->setPassword(Hash::make($data->getPassword()));
        $user->setName($data->getName());
        $user->setEmail($data->getEmail());
        Auth::login($user);

        return $this->userRepository->createUser($user);
    }
}
