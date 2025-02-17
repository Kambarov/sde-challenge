<?php

namespace Tests\Feature\Messages;

use App\Events\Messages\MessageCreated;
use App\Listeners\Messages\NotifySubscribers;
use App\Models\Message;
use App\Models\Tag;
use App\Models\User;
use App\Notifications\Messages\MessageCreatedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MessageActionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_message_create(): void
    {
        Event::fake([ MessageCreated::class ]);
        Notification::fake();

        $user = User::factory()
            ->has(User::factory(3), 'subscribers')
            ->create();

        $message = Message::factory()
            ->make();

        $tags = Tag::factory(3)->make();

        Sanctum::actingAs($user);

        $response = $this->postJson('api/v1/messages', [
            'text' => $message->text,
            'tags' => $tags->pluck('name')->toArray()
        ]);

        $response->assertCreated()
            ->assertJsonCount(1)
            ->assertJsonCount(3, 'data.tags')
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'text',
                    'author',
                    'tags',
                    'likes'
                ]
            ]);

        Event::assertDispatched(
            MessageCreated::class,
            function (MessageCreated $event) use ($message) {
                app(NotifySubscribers::class)->handle($event);

                Notification::assertSentTimes(MessageCreatedNotification::class, 3);

                return true;
            }
        );
    }

    public function test_message_like(): void
    {
        $user = User::factory()
            ->create();

        $anotherAuthor = User::factory()
            ->create();

        $message = Message::factory()
            ->byAuthor($anotherAuthor->id)
            ->has(Tag::factory(3))
            ->create();

        Sanctum::actingAs($user);

        $response = $this->patchJson(sprintf('api/v1/messages/%s/like', $message->id));

        $response->assertOk()
            ->assertJsonFragment([
                'likes' => 1
            ]);
    }

    public function test_message_update_own_message(): void
    {
        $user = User::factory()
            ->create();

        $message = Message::factory()
            ->byAuthor($user->id)
            ->create();

        $tags = Tag::factory(3)->make();

        Sanctum::actingAs($user);

        $response = $this->putJson('api/v1/messages/' . $message->id, [
            'text' => $message->text,
            'tags' => $tags->pluck('name')->toArray()
        ]);

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonCount(3, 'data.tags')
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'text',
                    'author',
                    'tags',
                    'likes'
                ]
            ]);
    }

    public function test_message_update_different_message(): void
    {
        $user = User::factory()
            ->create();

        $anotherAuthor = User::factory()
            ->create();

        $message = Message::factory()
            ->byAuthor($anotherAuthor->id)
            ->create();

        $tags = Tag::factory(3)->make();

        Sanctum::actingAs($user);

        $response = $this->putJson('api/v1/messages/' . $message->id, [
            'text' => $message->text,
            'tags' => $tags->pluck('name')->toArray()
        ]);

        $response->assertForbidden();
    }

    public function test_message_delete_own_message(): void
    {
        $user = User::factory()
            ->create();

        $message = Message::factory()
            ->byAuthor($user->id)
            ->has(Tag::factory(3))
            ->create();

        Sanctum::actingAs($user);

        $response = $this->deleteJson('api/v1/messages/' . $message->id);

        $response->assertNoContent();
    }

    public function test_message_delete_different_message(): void
    {
        $user = User::factory()
            ->create();

        $anotherAuthor = User::factory()
            ->create();

        $message = Message::factory()
            ->byAuthor($anotherAuthor->id)
            ->has(Tag::factory(3))
            ->create();

        Sanctum::actingAs($user);

        $response = $this->deleteJson('api/v1/messages/' . $message->id);

        $response->assertForbidden();
    }
}
