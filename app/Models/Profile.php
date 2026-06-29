<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Profile extends Model implements HasMedia
{
    use HasTranslations;
    use InteractsWithMedia;

    public array $translatable = [
        'name',
        'job_title',
        'location',
        'bio_short',
        'bio_long',
        'availability_badge',
        'about_heading',
        'about_bio_1',
        'about_bio_2',
        'hero_greeting',
        'hero_description',
        'hero_hire_label',
        'hero_cv_label',
        'hero_scroll_label',
        'experience_years_label',
        'footer_description',
    ];

    protected $fillable = [
        'name', 'brand_initials', 'job_title', 'email', 'phone', 'location',
        'bio_short', 'bio_long', 'profile_image', 'about_image', 'cv_path',
        'availability_badge', 'about_heading', 'about_bio_1', 'about_bio_2',
        'hero_greeting', 'hero_description', 'hero_hire_label', 'hero_cv_label',
        'hero_scroll_label', 'experience_years_value', 'experience_years_label',
        'footer_description', 'map_embed_url',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('profile')->singleFile();
        $this->addMediaCollection('about')->singleFile();
        $this->addMediaCollection('cv')->singleFile();
    }

    public function registerMediaConversions(?\Spatie\MediaLibrary\MediaCollections\Models\Media $media = null): void
    {
        $this->addMediaConversion('thumb')->width(300)->height(300)->sharpen(10)->format('webp');
        $this->addMediaConversion('webp')->format('webp');
    }
}
