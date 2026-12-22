<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\SoftDeletes;

trait HasSlug
{
    public static function makePersianSlug(string $text, int $maxLength = 160): string
    {
        $text = trim(mb_strtolower($text, 'UTF-8'));

        $text = preg_replace('/[^\p{L}\p{N}\s\-]+/u', '', $text);

        $text = preg_replace('/[\s\-]+/u', '-', $text);

        $slug = trim($text, '-');

        if (mb_strlen($slug, 'UTF-8') > $maxLength) {
            $slug = rtrim(mb_substr($slug, 0, $maxLength, 'UTF-8'), '-');
        }

        return $slug;
    }

    public static function generateSlug(string $title, string $column = 'slug', ?int $ignoreId = null): string
    {
        $baseSlug = self::makePersianSlug($title) ?: 'item';
        $slug = $baseSlug;
        $counter = 2;

        $usesSoftDeletes = in_array(SoftDeletes::class, class_uses_recursive(static::class), true);

        while(true){
            $query = $usesSoftDeletes ? static::withTrashed() : static::query();
            $exists = $query->where($column, $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists();

            if(! $exists) {
                return $slug;
            }

            $slug = "{$baseSlug}-{$counter}";
            $counter ++;
        }
    }
}
