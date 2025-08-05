<?php

namespace App\Interfaces;

use App\Models\User;

interface AuthRepositoryInterface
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
    public function store(string $name, string $email, string $password): User;

    /**
     * E-posta adresine göre kullanıcıyı getirir.
     *
     * @param string $email Aranacak e-posta adresi
     *
     * @return User|null Kullanıcı bulunursa User model'i, bulunamazsa null
     */
    public function getByEmail(string $email): ?User;

    /**
     * ID'ye göre kullanıcıyı getirir.
     *
     * @param int $id Aranacak kullanıcı ID'si
     *
     * @return User|null Kullanıcı bulunursa User model'i, bulunamazsa null
     */
    public function getById(int $id): ?User;
}
