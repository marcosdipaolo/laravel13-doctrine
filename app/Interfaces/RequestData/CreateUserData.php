<?php

namespace App\Interfaces\RequestData;

interface CreateUserData
{
    public function getName(): string;

    public function getEmail(): string;

    public function getPassword(): string;
}
