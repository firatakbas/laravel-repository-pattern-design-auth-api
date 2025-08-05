<?php

namespace App\Repositories;

use App\Interfaces\AuthRepositoryInterface;
use App\Models\User;

/**
 * AuthRepository sınıfı kullanıcı kimlik doğrulama veri erişim katmanını yönetir.
 *
 * Bu repository AuthRepositoryInterface'i implement eder ve
 * kullanıcı verilerine erişim işlemlerini gerçekleştirir.
 */
class AuthRepository implements AuthRepositoryInterface
{
    /**
     * Yeni kullanıcı kaydı oluşturur.
     *
     * @param string $name     Kullanıcının adı
     * @param string $email    Kullanıcının e-posta adresi
     * @param string $password Kullanıcının şifresi
     *
     * @return User Oluşturulan kullanıcı model'i
     */
    public function store(string $name, string $email, string $password): User
    {
        return User::create([
            'name'     => $name,
            'email'    => $email,
            'password' => $password,
        ]);
    }

    /**
     * E-posta adresine göre kullanıcıyı getirir.
     *
     * @param string $email Aranacak e-posta adresi
     *
     * @return User|null Kullanıcı bulunursa User model'i, bulunamazsa null
     */
    public function getByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    /**
     * ID'ye göre kullanıcıyı getirir.
     *
     * @param int $id Aranacak kullanıcı ID'si
     *
     * @return User|null Kullanıcı bulunursa User model'i, bulunamazsa null
     */
    public function getById(int $id): ?User
    {
        return User::find($id);
    }
}
