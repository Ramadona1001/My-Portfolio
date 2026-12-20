<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class BlogAuthor extends Model
{
    use HasTranslations;
    use SoftDeletes;

    public array $translatable = ['bio'];

    protected $fillable = [
        'name',
        'slug',
        'email',
        'profile_image',
        'bio',
        'social_links',
        'user_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'blog_author_id');
    }

    public function profileImageUrl(): ?string
    {
        return $this->profile_image ? asset($this->profile_image) : null;
    }
}