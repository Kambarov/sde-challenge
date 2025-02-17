<?php

namespace App\Services\Auth;

use App\Exceptions\Auth\PasswordMismatch;
use App\Exceptions\Auth\VerificationCodeMismatch;
use App\Services\Users\UserService;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(public readonly UserService $userService) {}

    public function verify(string $email, string $verificationCode)
    {
        $user = $this->userService->getByEmail(email: $email);

        if ($user->verification_code !== $verificationCode) {
            throw new VerificationCodeMismatch();
        }

        $user->markEmailAsVerified();
    }

    public function authenticate(string $email, string $password): string
    {
        $user = $this->userService->getByEmail(email: $email);

        if (! Hash::check($password, $user->password)) {
            throw new PasswordMismatch();
        }

        $this->userService->createSession(user: $user);

        return $user->createToken('Personal Access Token')->plainTextToken;
    }
}
