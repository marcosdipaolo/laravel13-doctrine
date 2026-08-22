<?php

namespace App\Services;

use App\Interfaces\RequestData\CreateClientData;
use App\Repositories\ClientRepository;

class ClientService
{
    public function __construct(
        private ClientRepository $clientRepository
    ) {}

    public function findAllClients(): array
    {
        return $this->clientRepository->findAll();
    }

    public function createClient(CreateClientData $data): mixed
    {
        // return $this->clientRepository->createClient
    }
}
