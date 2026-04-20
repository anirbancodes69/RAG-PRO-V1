<?php

namespace App\Services;

class TextSanitizer
{
    public function clean(string $text): string
    {
        // Convert to UTF-8 safely
        $text = mb_convert_encoding($text, 'UTF-8', 'UTF-8');

        // Remove invalid UTF-8 characters
        $text = preg_replace('/[^\x20-\x7E\s]/u', ' ', $text);

        // Remove excessive whitespace
        $text = preg_replace('/\s+/', ' ', $text);

        return trim($text);
    }
}