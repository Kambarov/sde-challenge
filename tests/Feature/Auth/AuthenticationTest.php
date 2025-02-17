<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_successful_authentication(): void
    {
        $password = Str::random(8);

        $user = User::factory()
            ->byPassword($password)
            ->create();

        $response = $this->postJson('api/v1/login', [
            'email' => $user->email,
            'password' => $password,
        ]);

        $response->assertOk()
            ->assertExactJsonStructure([
                'token',
            ]);
    }

    /**
     * A basic feature test example.
     */
    public function test_login_fail(): void
    {
        $password = Str::random(8);

        $user = User::factory()
            ->create();

        $response = $this->postJson('api/v1/login', [
            'email' => $user->email,
            'password' => $password,
        ]);

        $response->assertUnauthorized()
            ->assertJson([
                'message' => trans('auth.failed')
            ]);
    }

    public function test_logout(): void
    {
        $user = User::factory()
            ->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('api/v1/logout');

        $response->assertOk()
            ->assertJson([
                'message' => trans('auth.logout')
            ]);
    }

    public function test_get_me()
    {
        $user = User::factory()
            ->create();

        Sanctum::actingAs($user);

        $response = $this->getJson('api/v1/me');

        $response->assertOk()
            ->assertJsonStructure([
                'user' => [
                    'id',
                    'name',
                    'email',
                ]
            ]);
    }
}
