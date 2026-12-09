<?php

namespace App\Support;

class AdminInput
{
    /**
     * Convert a newline-separated textarea value into a clean array of strings.
     *
     * @return array<int, string>
     */
    public static function lines(?string $value): array
    {
        if ($value === null || trim($value) === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $value) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $line) => $line !== ''));
    }
}
