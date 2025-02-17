<?php

namespace App\Services\Messages;

use App\Events\Messages\MessageCreated;
use App\Models\Message;
use App\Services\Tags\TagService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MessageService
{
    public function __construct(public readonly TagService $tagService) {}

    public function all(
        int $limit,
        ?string $search = null,
        ?array $tags = [],
        ?int $author = null,
        ?string $createdAtFrom = null,
        ?string $createdAtTo = null
    ): LengthAwarePaginator
    {
        return Message::with('tags', 'author')
            ->latest('id')
            ->withCount('likes')
            ->when($search, fn ($query) => $query->where('text', 'like', "%$search%"))
            ->when($tags, function ($query) use ($tags) {
                $query->whereHas('tags', function ($query) use ($tags) {
                    $query->whereIn('tags.id', $tags);
                });
            })
            ->when($author, fn ($query) => $query->where('author_id', $author))
            ->when($createdAtFrom, fn ($query) => $query->whereDate('created_at', '>=', $createdAtFrom))
            ->when($createdAtTo, fn ($query) => $query->whereDate('created_at', '<=', $createdAtTo))
            ->paginate($limit);
    }

    public function create(int $authorId, string $text, array $tags): Message
    {
        $message = Message::query()->create([
            'author_id' => $authorId,
            'text' => $text,
        ]);

        $this->setTag(message: $message, tags: $tags);

        $message->load('tags', 'author');

        MessageCreated::dispatch($message);

        return $message;
    }

    public function update(Message $message, string $text, array $tags): Message
    {
        $message->update([
            'text' => $text,
        ]);

        $this->setTag(message: $message, tags: $tags);

        $message->load('tags', 'author');

        return $message;
    }

    public function delete(Message $message): ?bool
    {
        return $message->delete();
    }

    public function like(int $userId, Message $message): Message
    {
        $message->likes()->toggle([$userId]);

        return $message->refresh()->loadCount('likes');
    }

    private function setTag(Message $message, array $tags): void
    {
        $tagIds = [];

        foreach ($tags as $tag) {
            $tagIds[] = $this->tagService->create($tag)->id;
        }

        $message->tags()->sync($tagIds);
    }
}
