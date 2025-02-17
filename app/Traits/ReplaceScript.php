<?php

namespace App\Traits;

trait ReplaceScript
{
    public function replaceScript(string $text): array|string
    {
        return str_replace('<script', '', $text);
    }
}
