<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\Auth\PasswordMismatch;
use App\Exceptions\Auth\VerificationCodeMismatch;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\VerifyEmailRequest;
use App\Http\Resources\Users\UserResource;
use App\Models\User;
use App\Notifications\Auth\UserRegistered;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(public readonly AuthService $service) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::query()->create($request->validated());

        $user->notify(new UserRegistered());

        return response()->json([
            'message' => trans('auth.register')
        ], 201);
    }

    /**
     * @throws VerificationCodeMismatch
     */
    public function verifyEmail(VerifyEmailRequest $request): JsonResponse
    {
        $this->service->verify(
            email: $request->validated('email'),
            verificationCode: $request->validated('verification_code')
        );

        return response()->json([
            'message' => trans('auth.email verified')
        ]);
    }

    /**
     * @throws PasswordMismatch
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $token = $this->service->authenticate(
            email: $request->validated('email'),
            password: $request->validated('password'),
        );

        return response()->json([
            'token' => $token,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        auth('sanctum')->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => trans('auth.logout')
        ]);
    }

    public function me(): JsonResponse
    {
        return response()->json([
            'user' => UserResource::make(
                auth('sanctum')->user()
                    ->load('messages', 'subscribers')
            )
        ]);
    }
}
