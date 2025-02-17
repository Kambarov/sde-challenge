<?php

namespace App\Http\Resources\Messages;

use App\Http\Resources\Tags\TagResource;
use App\Http\Resources\Users\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'text' => $this->text,
            'likes' => $this->likes_count,
            'tags' => TagResource::collection($this->whenLoaded('tags')),
            'author' => UserResource::make($this->whenLoaded('author'))
        ];
    }
}
