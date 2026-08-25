<?php

namespace App\Interfaces\RequestData;

interface LoginData
{
    public function getEmail(): string;

    public function getRequestPassword(): string;
}
