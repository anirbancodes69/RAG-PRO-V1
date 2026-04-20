<?php

namespace App\Services;

class ChunkingService
{
    public function chunk(string $text): array
    {
        $words = explode(' ', $text);

        $size = 100;
        $overlap = 20;

        $chunks = [];

        for ($i = 0; $i < count($words); $i += ($size - $overlap)) {
            $chunks[] = implode(' ', array_slice($words, $i, $size));
        }

        return $chunks;
    }
}