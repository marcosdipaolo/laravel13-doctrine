<?php

namespace App\Repositories;

use App\Entities\Client;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;

/**
 * @extends EntityRepository<Client>
 */
class ClientRepository extends EntityRepository
{
    public function __construct(EntityManagerInterface $em)
    {
        parent::__construct($em, $em->getClassMetadata(Client::class));
    }

    public function createClient() {}
}
