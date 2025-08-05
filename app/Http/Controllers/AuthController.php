<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthLoginRequest;
use App\Http\Requests\AuthStoreRequest;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService)
    {
    }

    public function login(AuthLoginRequest $request)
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

    public function store(AuthStoreRequest $request)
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

    public function logout()
    {
        request()->user()->tokens()->delete();
        return response()->json([
            'status'  => true,
            'message' => 'Çıkış Yapıldı',
        ]);
    }
}
