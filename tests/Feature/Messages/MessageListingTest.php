<?php

namespace Tests\Feature\Messages;

use App\Models\Message;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MessageListingTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * A basic feature test example.
     */
    public function test_messages_list(): void
    {
        $user = User::factory()
            ->create();

        Message::factory(10)
            ->has(Tag::factory(1))
            ->create();

        Sanctum::actingAs($user);

        $response = $this->getJson('api/v1/messages');

        $response->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'text',
                        'author',
                        'tags',
                        'likes'
                    ]
                ]
            ]);
    }

    /**
     * A basic feature test example.
     */
    public function test_message_with_author_filter(): void
    {
        $user = User::factory()
            ->create();

        $author = User::factory()
            ->create();

        Message::factory(3)
            ->byAuthor($author->id)
            ->has(Tag::factory(1))
            ->create();

        Message::factory(10)
            ->has(Tag::factory(1))
            ->create();

        Sanctum::actingAs($user);

        $response = $this->getJson(sprintf('api/v1/messages?author=%s', $author->id));

        $response->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'text',
                        'author',
                        'tags',
                        'likes'
                    ]
                ]
            ]);
    }

    /**
     * A basic feature test example.
     */
    public function test_message_with_tags_filter(): void
    {
        $user = User::factory()
            ->create();

        $tag = Tag::factory()->create();

        $message = Message::factory()
            ->create();

        $message->tags()->attach([$tag->id]);

        Message::factory(10)
            ->has(Tag::factory(1))
            ->create();

        Sanctum::actingAs($user);

        $response = $this->getJson(sprintf('api/v1/messages?tags[]=%s', $tag->id));

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'text',
                        'author',
                        'tags',
                        'likes'
                    ]
                ]
            ]);
    }

    /**
     * A basic feature test example.
     */
    public function test_message_with_search_filter(): void
    {
        $user = User::factory()
            ->create();

        $text = $this->faker->text(240);

        Message::factory()
            ->has(Tag::factory(1))
            ->byText($text)
            ->create();

        Message::factory(10)
            ->has(Tag::factory(1))
            ->create();

        Sanctum::actingAs($user);

        $response = $this->getJson(sprintf('api/v1/messages?search=%s', $text));

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'text',
                        'author',
                        'tags',
                        'likes'
                    ]
                ]
            ]);
    }

    /**
     * A basic feature test example.
     */
    public function test_message_with_created_at_filter(): void
    {
        $user = User::factory()
            ->create();

        Message::factory(3)
            ->has(Tag::factory(1))
            ->byCreatedAt(now()->addDays(2))
            ->create();

        Message::factory(10)
            ->has(Tag::factory(1))
            ->create();

        Sanctum::actingAs($user);

        $response = $this->getJson(
            sprintf(
                'api/v1/messages?created_at_from=%s&created_at_to=%s',
                now()->addDays(2)->format('Y-m-d'),
                now()->addDays(4)->format('Y-m-d')
            )
        );

        $response->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'text',
                        'author',
                        'tags',
                        'likes'
                    ]
                ]
            ]);
    }
}
