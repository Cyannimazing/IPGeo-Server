<?php

namespace App\Services;

use App\Interfaces\AuthRepositoryInterface;
use App\Interfaces\AuthServiceInterface;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Hash;

class AuthService implements AuthServiceInterface
{
    public function __construct(private readonly AuthRepositoryInterface $authRepository)
    {
    }

    public function login(string $email, string $password)
    {
        $user = $this->authRepository->findByEmail($email);

        if (! $user || ! Hash::check($password, $user->password)) {
            throw new Exception('Invalid credentials.');
        }

        $token = $this->authRepository->createToken($user);

        return [$user, $token];
    }

    public function logout(User $user)
    {
        $this->authRepository->deleteCurrentToken($user);
    }
}
