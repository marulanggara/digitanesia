<?php

namespace App\Models;

use App\Models\Concerns\Content;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    use Content;

    protected $casts = ['tags' => 'array', 'features' => 'array', 'gallery' => 'array'];

    protected static function booted(): void
    {
        static::saving(fn (self $p) => $p->slug = $p->slug ?: static::uniqueSlug($p->title, $p->id));
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'project';
        $slug = $base;
        for ($i = 2; static::where('slug', $slug)->where('id', '!=', $ignoreId)->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }
}
