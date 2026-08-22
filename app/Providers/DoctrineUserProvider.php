<?php

namespace App\Providers;

use Doctrine\ORM\EntityManagerInterface;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Contracts\Hashing\Hasher;

class DoctrineUserProvider implements UserProvider
{
    public function __construct(
        protected EntityManagerInterface $em,
        protected Hasher $hasher,
        protected string $entityClass
    ) {}

    #[\Override]
    public function retrieveById($identifier): ?Authenticatable
    {
        return $this->em->find($this->entityClass, $identifier);
    }

    #[\Override]
    public function retrieveByToken($identifier, $token): ?Authenticatable
    {
        return null;
    }

    #[\Override]
    public function updateRememberToken(Authenticatable $user, $token): void
    {
        // No requerido si no usas cookies de "recuérdame"
    }

    #[\Override]
    public function retrieveByCredentials(array $credentials): ?Authenticatable
    {
        if (empty($credentials) || (count($credentials) === 1 && isset($credentials['password']))) {
            return null;
        }

        $criteria = array_filter($credentials, fn ($key) => $key !== 'password', ARRAY_FILTER_USE_KEY);

        return $this->em->getRepository($this->entityClass)->findOneBy($criteria);
    }

    #[\Override]
    public function validateCredentials(Authenticatable $user, array $credentials): bool
    {
        return $this->hasher->check($credentials['password'], $user->getAuthPassword());
    }

    #[\Override]
    public function rehashPasswordIfRequired(Authenticatable $user, array $credentials, bool $force = false): void
    {
        // Requerido por la interfaz en Laravel moderno
    }
}
