<?php

namespace App\Repositories;

use App\Interfaces\AuthRepositoryInterface;
use App\Models\User;

class AuthRepository implements AuthRepositoryInterface
{
    public function store(string $name, string $email, string $password)
    {
        return User::create([
            'name'     => $name,
            'email'    => $email,
            'password' => $password,
        ]);
    }

    public function getByEmail(string $email)
    {
        return User::where('email', $email)->first();
    }

    public function getById(int $id)
    {
        return User::find($id);
    }
}
