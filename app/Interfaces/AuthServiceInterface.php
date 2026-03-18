<?php

namespace App\Interfaces;

use App\Models\User;

interface AuthServiceInterface
{
    public function login(string $email, string $password);

    public function logout(User $user);
}
