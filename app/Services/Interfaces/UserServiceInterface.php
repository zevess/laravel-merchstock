<?php

namespace App\Services\Interfaces;

use App\Models\User;

interface UserServiceInterface
{
    public function register(array $data): User;

    public function attempt(string $email, string $password, bool $remember = false): bool;

    public function logout(): void;

}
