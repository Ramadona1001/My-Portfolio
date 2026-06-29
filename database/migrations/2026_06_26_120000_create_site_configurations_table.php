<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_configurations', function (Blueprint $table) {
            $table->id();
            $table->json('meta_title')->nullable();
            $table->json('meta_description')->nullable();
            $table->json('meta_keywords')->nullable();
            $table->json('og_title')->nullable();
            $table->json('og_description')->nullable();
            $table->json('twitter_title')->nullable();
            $table->json('twitter_description')->nullable();
            $table->string('robots')->default('index, follow');
            $table->json('loader_tag')->nullable();
            $table->json('loader_brand')->nullable();
            $table->json('loader_status')->nullable();
            $table->boolean('loader_enabled')->default(true);
            $table->string('brand_initials', 10)->nullable();
            $table->boolean('use_logo')->default(false);
            $table->json('nav_hire_label')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_configurations');
    }
};
