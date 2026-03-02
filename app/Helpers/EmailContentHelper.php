<?php

namespace App\Helpers;

class EmailContentHelper
{
    public static function get(string $key, array $data = [], string $locale = 'pl'): string
    {
        // 1. Pobierz z configa: emails_content.welcome.subject.pl
        $text = config("email_content.{$key}.{$locale}");

        if (!$text) return "[MISSING: {$key}.{$locale}]";

        // 2. Podmień zmienne :zmienna na wartość
        foreach ($data as $placeholder => $value) {
            if (is_scalar($value)) {
                $text = str_replace(':'.$placeholder, $value, $text);
            }
        }

        return $text;
    }
}