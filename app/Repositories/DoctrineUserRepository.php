<?php

namespace App\Repositories;

use App\Entities\User;
use App\Interfaces\Repositories\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;

/**
 * @extends EntityRepository<User>
 */
class DoctrineUserRepository extends EntityRepository implements UserRepository
{
    public function __construct(private EntityManagerInterface $em)
    {
        parent::__construct($em, $em->getClassMetadata(User::class));
    }

    public function createUser(User $user, bool $flush = true): User
    {
        $this->getEntityManager()->persist($user);
        if ($flush) {
            $this->getEntityManager()->flush();
        }

        return $user;
    }
}
