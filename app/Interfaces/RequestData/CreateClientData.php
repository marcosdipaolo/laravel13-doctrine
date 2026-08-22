<?php

namespace App\Interfaces\RequestData;

interface CreateClientData
{
    public function getUserId(): int;

    public function getType(): string;
}
