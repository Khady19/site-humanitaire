<?php

namespace App\Service;

class TextService
{
    public function truncate(string $text, int $length = 100, string $separator = '...'): string
    {
        if (strlen($text) <= $length) {
            return $text;
        }

        $text = substr($text, 0, $length);
        $text = preg_replace('/\s+?\(\s*?\)$/', '', $text);
        return rtrim($text) . $separator;
    }
}
