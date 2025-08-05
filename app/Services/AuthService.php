<?php

namespace App\Services;

use App\Interfaces\AuthRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * AuthService sınıfı kimlik doğrulama iş mantığını yönetir.
 *
 *  Bu servis kullanıcı giriş, kayıt ve kullanıcı bilgilerini alma işlemlerini gerçekleştirir.*
 */
class AuthService
{
    /**
     * AuthService constructor.
     *
     * @param AuthRepositoryInterface $authRepositoryInterface
     */
    public function __construct(private AuthRepositoryInterface $authRepositoryInterface)
    {
    }

    /**
     * Kullanıcı giriş işlemini gerçekleştirir.
     *
     * E-posta adresi ile kullanıcıyı bulur ve şifreyi doğrular.
     *
     * @param string $email    Kullanıcının e-posta adresi
     * @param string $password Kullanıcının şifresi
     *
     * @return User|null Başarılı giriş durumunda User model'i, başarısız durumda null
     */
    public function login(string $email, string $password): ?User
    {
        $user = $this->authRepositoryInterface->getByEmail($email);

        if (!$user || !Hash::check($password, $user->password)) {
            return null;
        }

        return $user;
    }


    /**
     *
     * Yeni kullanıcı kaydı oluşturur.
     *
     * E-posta adresinin daha önce kayıtlı olup olmadığını kontrol eder,
     * yeni kullanıcı oluşturur ve profil kaydı ekler.
     *
     * @throws \Throwable
     *
     * @param string $email    Kullanıcının e-posta adresi
     * @param string $password Kullanıcının şifresi
     * @param string $name     Kullanıcının adı
     *
     * @return User|null Başarılı giriş durumunda User model'i, başarısız durumda null
     */
    public function store(string $name, string $email, string $password): ?User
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

    /**
     * ID'ye göre kullanıcı bilgilerini getirir.
     *
     * @param string $id Kullanıcının ID'si
     *
     * @return User|null Başarılı giriş durumunda User model'i, başarısız durumda null
     */
    public function getById(string $id): ?User
    {
        return $this->authRepositoryInterface->getById($id);
    }
}
