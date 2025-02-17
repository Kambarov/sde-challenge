<?php

namespace App\Http\Resources\Messages;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class MessageCollectionResource extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => MessageResource::collection($this->collection),
            'meta' => [
                'total' => $this->resource->total(),
                'limit' => $this->resource->perPage(),
                'page' => $this->resource->currentPage(),
            ],
        ];
    }
}
