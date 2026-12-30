<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;

class SlugHelper
{
    /**
     * Build a URL-friendly slug that preserves Persian/Unicode letters and digits.
     */
    public static function make(string $value, string $fallback = 'item'): string
    {
        $slug = mb_strtolower(trim($value), 'UTF-8');
        // Replace Arabic Yeh/Kaf with Persian equivalents for consistent URLs
        $slug = str_replace(['ي', 'ك', 'ة', '‌'], ['ی', 'ک', 'ه', '-'], $slug);
        // Replace non-letter/non-number runs with a single hyphen
        $slug = preg_replace('/[^\p{L}\p{N}]+/u', '-', $slug) ?? '';
        $slug = trim($slug, '-');

        return $slug !== '' ? mb_substr($slug, 0, 180, 'UTF-8') : $fallback;
    }

    /**
     * Generate a unique slug for the given Eloquent model class.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function unique(string $modelClass, string $value, ?int $ignoreId = null, string $fallback = 'item'): string
    {
        $base = self::make($value, $fallback);
        $slug = $base;
        $counter = 2;

        while ($modelClass::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = mb_substr($base, 0, 168, 'UTF-8').'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
