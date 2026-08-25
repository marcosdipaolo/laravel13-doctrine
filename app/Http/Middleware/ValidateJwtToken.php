<?php

namespace App\Http\Middleware;

use App\Entities\User;
use App\Services\JwtService;
use Closure;
use Doctrine\ORM\EntityManagerInterface;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateJwtToken
{
    public function __construct(
        private EntityManagerInterface $em,
        private JwtService $jwt
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json(['error' => 'Token not provided.'], 401);
        }

        $decoded = $this->jwt->decode($token);

        if (! $decoded) {
            return response()->json(['error' => 'Invalid or expired token.'], 401);
        }

        $user = $this->em->find(User::class, $decoded['sub']);

        if (! $user) {
            return response()->json(['error' => 'User no longer exists.'], 401);
        }

        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
