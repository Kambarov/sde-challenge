<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\Auth\UserRegistered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Tests\TestCase;

class RegisterFlowTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * A basic feature test example.
     */
    public function test_register(): void
    {
        Notification::fake();

        $password = Str::password(8);

        $user = User::factory()
            ->byPassword($password)
            ->make();

        $response = $this->postJson('api/v1/register', [
            'name' => $user->name,
            'email' => $user->email,
            'password' => $password,
            'password_confirmation' => $password
        ]);

        $response->assertCreated()
            ->assertJson([
                'message' => trans('auth.register'),
            ]);

        Notification::assertSentTimes(UserRegistered::class, 1);
    }

    /**
     * A basic feature test example.
     */
    public function test_register_check_validation(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson('api/v1/register', [
                'name' => $this->faker->name,
                'email' => $user->email,
                'password' => Str::password(8),
                'password_confirmation' => Str::password(8)
            ]);

        $response->assertUnprocessable();
    }

    /**
     * A basic feature test example.
     */
    public function test_verify_email(): void
    {
        $user = User::factory()
            ->create();

        $response = $this->postJson('api/v1/verify-email', [
                'email' => $user->email,
                'verification_code' => $user->verification_code
            ]);

        $response->assertOk()
            ->assertJson([
                'message' => trans('auth.email verified'),
            ]);
    }

    /**
     * A basic feature test example.
     */
    public function test_verify_email_with_wrong_code(): void
    {
        $verificationCode = Str::random(6);

        $user = User::factory()
            ->create();

        $response = $this->postJson('api/v1/verify-email', [
                'email' => $user->email,
                'verification_code' => $verificationCode
            ]);

        $response->assertBadRequest()
            ->assertJson([
                'message' => trans('auth.verification code mismatch'),
            ]);
    }
}
