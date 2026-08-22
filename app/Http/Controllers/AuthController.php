<?php

namespace App\Http\Controllers;

use App\Entities\User;
use App\Http\Requests\CreateUserRequest;
use Doctrine\ORM\EntityManagerInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function register(CreateUserRequest $request, EntityManagerInterface $em)
    {
        try {
            $user = new User();
            $user->setPassword(Hash::make($request->input('password')));
            $user->setName($request->input('name'));
            $user->setEmail($request->input('email'));

            $em->persist($user);
            $em->flush();

            // 4. Iniciar sesión en el Guard de Laravel usando la entidad de Doctrine
            Auth::login($user);

            return response()->json($user);
        } catch(\Throwable $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
}
