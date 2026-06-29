<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TechStackItem extends Model
{
    protected $fillable = ['icon_class', 'title', 'sort_order'];
}
