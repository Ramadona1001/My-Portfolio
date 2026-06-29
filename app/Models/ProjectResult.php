<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class ProjectResult extends Model
{
    use HasTranslations;

    public array $translatable = ['value', 'label'];

    protected $fillable = ['project_id', 'value', 'label', 'sort_order'];
}
