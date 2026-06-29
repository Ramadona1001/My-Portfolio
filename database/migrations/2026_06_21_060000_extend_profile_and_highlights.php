<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->json('about_heading')->nullable()->after('availability_badge');
            $table->json('about_bio_1')->nullable()->after('about_heading');
            $table->json('about_bio_2')->nullable()->after('about_bio_1');
            $table->json('hero_greeting')->nullable()->after('about_bio_2');
            $table->json('hero_description')->nullable()->after('hero_greeting');
            $table->json('hero_hire_label')->nullable()->after('hero_description');
            $table->json('hero_cv_label')->nullable()->after('hero_hire_label');
            $table->json('hero_scroll_label')->nullable()->after('hero_cv_label');
            $table->string('experience_years_value')->nullable()->after('hero_scroll_label');
            $table->json('experience_years_label')->nullable()->after('experience_years_value');
            $table->json('footer_description')->nullable()->after('experience_years_label');
            $table->string('map_embed_url')->nullable()->after('footer_description');
        });

        Schema::create('profile_highlights', function (Blueprint $table) {
            $table->id();
            $table->json('text');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profile_highlights');

        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn([
                'about_heading', 'about_bio_1', 'about_bio_2',
                'hero_greeting', 'hero_description',
                'hero_hire_label', 'hero_cv_label', 'hero_scroll_label',
                'experience_years_value', 'experience_years_label',
                'footer_description', 'map_embed_url',
            ]);
        });
    }
};
