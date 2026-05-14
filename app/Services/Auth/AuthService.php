<?php

namespace App\Services\Auth;

use App\Services\Auth\DTO\LoginDTO;
use App\Services\Auth\Interfaces\AuthServiceInterface;
use App\Services\Enums\ResponseStatusCodesEnum;
use Illuminate\Support\Facades\Auth;

class AuthService implements AuthServiceInterface
{

    public function login(LoginDTO $loginData): array
    {
        $credentials = [
            'email' => $loginData->email,
            'password' => $loginData->password
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user?->createToken($user->email);

            return [
                'user' => $user,
                'token' => $token->plainTextToken,
            ];
        }

        throw new \Exception('Login failed!', ResponseStatusCodesEnum::UNAUTHORIZED->value);
    }

    public function logout(): void
    {
        Auth::user()?->tokens()->delete();
    }

}
