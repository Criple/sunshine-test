<?php

namespace App\Services\Auth\Interfaces;

use App\Services\Auth\DTO\LoginDTO;

interface AuthServiceInterface
{

    public function login(LoginDTO $loginData): array;

    public function logout(): void;

}
