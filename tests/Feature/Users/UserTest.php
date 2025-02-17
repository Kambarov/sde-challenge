<?php

namespace Tests\Feature\Users;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_list(): void
    {
        User::factory(5)
            ->has(Message::factory(3))
            ->has(User::factory(5), 'subscribers')
            ->create();

        $user = User::factory()
            ->create();

        Sanctum::actingAs($user);

        $response = $this->getJson('api/v1/users');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'email',
                        'subscribers_count',
                        'messages_count'
                    ]
                ]
            ]);
    }

    public function test_user_subscribe(): void
    {
        $author = User::factory()
            ->has(Message::factory(3))
            ->has(User::factory(5), 'subscribers')
            ->create();

        $user = User::factory()
            ->create();

        Sanctum::actingAs($user);

        $response = $this->postJson(sprintf('api/v1/users/%s/subscribe', $author->id));

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'email',
                    'subscribers_count',
                    'messages_count'
                ]
            ]);
    }
}
