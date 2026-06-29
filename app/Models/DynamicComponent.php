<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class DynamicComponent extends Model
{
    use HasTranslations;

    public array $translatable = ['content'];

    protected $fillable = ['key', 'name', 'schema', 'content', 'is_active'];

    protected function casts(): array
    {
        return [
            'schema' => 'array',
            'content' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
