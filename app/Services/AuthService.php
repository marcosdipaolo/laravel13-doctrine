<?php

namespace App\Services;

use App\Entities\User;
use App\Interfaces\Repositories\UserRepository;
use App\Interfaces\RequestData\CreateUserData;
use App\Interfaces\RequestData\LoginData;
use App\Interfaces\Services\AuthApi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\UnauthorizedException;

class AuthService implements AuthApi
{
    public function __construct(
        private UserRepository $userRepository,
        private JwtService $jwtService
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

    public function loginUser(LoginData $data): string
    {
        /** User $user */
        $user = $this->userRepository->findOneBy([
            'email' => $data->getEmail(),
        ]);
        if (Hash::check($data->getRequestPassword(), $user->getPassword())) {
            return $this->jwtService->encode([
                'sub' => $user->getId(), // <--- Ensure this is explicitly set
                'email' => $user->getEmail(),
                'iat' => time(),
                'exp' => time() + (60 * 60), // Expires in 1 hour
            ]);
        }
        throw new UnauthorizedException('User not found.', 401);
    }
}
