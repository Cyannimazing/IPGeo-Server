<?php

namespace App\Interfaces;

use App\Models\User;

interface AuthRepositoryInterface
{
    public function findByEmail(string $email);

    public function createToken(User $user, string $tokenName = 'auth_token');

    public function deleteCurrentToken(User $user);
}
