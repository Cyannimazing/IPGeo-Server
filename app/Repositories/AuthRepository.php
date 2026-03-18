<?php

namespace App\Repositories;

use App\Interfaces\AuthRepositoryInterface;
use App\Models\User;

class AuthRepository implements AuthRepositoryInterface
{
    public function findByEmail(string $email)
    {
        return User::query()->where('email', $email)->first();
    }

    public function createToken(User $user, string $tokenName = 'auth_token')
    {
        return $user->createToken($tokenName)->plainTextToken;
    }

    public function deleteCurrentToken(User $user)
    {
        $user->tokens()->delete();
    }
}
