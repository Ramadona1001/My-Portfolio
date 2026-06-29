<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->json('heading_1')->nullable()->after('intro');
            $table->json('heading_2')->nullable()->after('heading_1');
            $table->json('paragraph_1')->nullable()->after('heading_2');
            $table->json('paragraph_2')->nullable()->after('paragraph_1');
            $table->json('paragraph_3')->nullable()->after('paragraph_2');
            $table->json('paragraph_4')->nullable()->after('paragraph_3');
            $table->json('list_item_1')->nullable()->after('paragraph_4');
            $table->json('list_item_2')->nullable()->after('list_item_1');
            $table->json('list_item_3')->nullable()->after('list_item_2');
            $table->json('quote')->nullable()->after('list_item_3');
            $table->json('read_time_label')->nullable()->after('read_time_minutes');
            $table->string('author_name')->nullable()->after('author_id');
            $table->string('author_image')->nullable()->after('author_name');
        });

        Schema::create('homepage_sections', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('badge')->nullable();
            $table->json('title')->nullable();
            $table->json('subtitle')->nullable();
            $table->json('settings')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_sections');

        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn([
                'heading_1', 'heading_2',
                'paragraph_1', 'paragraph_2', 'paragraph_3', 'paragraph_4',
                'list_item_1', 'list_item_2', 'list_item_3',
                'quote', 'read_time_label', 'author_name', 'author_image',
            ]);
        });
    }
};
