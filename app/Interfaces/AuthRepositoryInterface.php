<?php

namespace App\Interfaces;

interface AuthRepositoryInterface
{
    public function store(string $name, string $email, string $password);

    public function getByEmail(string $email);

    public function getById(int $id);
}
