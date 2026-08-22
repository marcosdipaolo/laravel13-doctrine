<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateUserRequest;
use App\Interfaces\Services\AuthApi;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function __construct(
        private AuthApi $authService
    ) {}

    /**
     * @return JsonResponse
     */
    public function register(CreateUserRequest $request)
    {
        try {
            $user = $this->authService->createUser($request);

            return response()->json($user);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
}
