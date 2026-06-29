<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Translatable\HasTranslations;

class Page extends Model
{
    use HasSeo;
    use HasTranslations;
    use SoftDeletes;

    public array $translatable = ['title', 'content'];

    protected $fillable = ['slug', 'title', 'content', 'template', 'is_published', 'sort_order'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saving(function (Page $page) {
            if ($page->slug) {
                $page->slug = Str::slug($page->slug);
            }
        });

        static::saved(fn () => cache()->forget('pages.published'));
        static::deleted(fn () => cache()->forget('pages.published'));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
