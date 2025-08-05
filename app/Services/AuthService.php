<?php

namespace App\Services;

use App\Interfaces\AuthRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(private AuthRepositoryInterface $authRepositoryInterface)
    {
    }

    public function login(string $email, string $password)
    {
        $user = $this->authRepositoryInterface->getByEmail($email);

        if (!$user || !Hash::check($password, $user->password)) {
            return null;
        }

        return $user;
    }

    /**
     * @throws \Throwable
     */
    public function store(string $name, string $email, string $password)
    {
        return DB::transaction(function () use ($name, $email, $password) {

            $user = $this->authRepositoryInterface->getByEmail($email);

            if ($user) {
                return null;
            }

            $password = Hash::make($password);

            $user = $this->authRepositoryInterface->store($name, $email, $password);

            $user->profile()->create([
                'biod' => null,
            ]);

            return $user;
        });
    }

    public function getById(string $id)
    {
        return $this->authRepositoryInterface->getById($id);
    }
}
