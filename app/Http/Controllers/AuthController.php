<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthLoginRequest;
use App\Http\Requests\AuthStoreRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

/**
 * AuthController sınıfı kullanıcı kimlik doğrulama işlemlerini yönetir
 *
 * Bu controller giriş yapma, kayıt olma, çıkış yapma işlemlerini sağlar
 *
 */
class AuthController extends Controller
{
    /**
     * AuthController constructor.
     *
     * @param AuthService $authService
     */
    public function __construct(private AuthService $authService)
    {
    }

    /**
     * Kullanıcı giriş işlemini gerçekleştirir.
     *
     * @param AuthLoginRequest $request Giriş için gerekli e-posta ve şifre bilgilerini içeren request
     *
     * @return JsonResponse Başarılı giriş durumunda token ve kullanıcı bilgileri, başarısız durumda hata mesajı
     */
    public function login(AuthLoginRequest $request): JsonResponse
    {
        $user = $this->authService->login($request->email, $request->password);

        if (!$user) {
            return response()->json([
                'error' => 'E-posta veya şifre hatalı.',
            ], 401);
        }

        $token = $user->createToken($user->email)->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => $user,
        ]);
    }

    /**
     * Yeni kullanıcı kaydı oluşturur.
     *
     *
     * @throws \Throwable DB transaction bir kayıt işlemin de hata varsa rollback atar
     *
     * @param AuthStoreRequest $request Kayıt için gerekli ad, e-posta ve şifre bilgilerini içeren request
     *
     * @return JsonResponse
     */
    public function store(AuthStoreRequest $request): JsonResponse
    {
        $user = $this->authService->store($request->name, $request->email, $request->password);

        if (!$user) {
            return response()->json([
                'error' => 'Bu E-posta kayıtlı',
            ]);
        }

        $user->load('profile');

        return response()->json([
            'message' => 'Kullanıcı kayıt oldu',
            'user'    => $user,
        ]);
    }

    /**
     * Kullanıcının oturumunu sonlandırır.
     *
     * Kullanıcının tüm API tokenlarını siler ve çıkış işlemini gerçekleştirir.
     *
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
        request()->user()->tokens()->delete();
        return response()->json([
            'status'  => true,
            'message' => 'Çıkış Yapıldı',
        ]);
    }
}
