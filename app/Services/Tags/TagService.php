<?php

namespace App\Services\Tags;

use App\Models\Tag;

class TagService
{
    public function create(string $name): Tag
    {
        return Tag::query()
            ->firstOrCreate([
                'name' => $name,
            ]);
    }
}
