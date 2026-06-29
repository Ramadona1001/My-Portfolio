<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_configurations', function (Blueprint $table) {
            $table->json('footer_description')->nullable()->after('nav_hire_label');
            $table->json('footer_quick_links_heading')->nullable()->after('footer_description');
            $table->json('footer_services_heading')->nullable()->after('footer_quick_links_heading');
            $table->json('footer_contact_heading')->nullable()->after('footer_services_heading');
            $table->json('footer_rights')->nullable()->after('footer_contact_heading');
            $table->string('footer_privacy_url')->nullable()->after('footer_rights');
            $table->string('footer_terms_url')->nullable()->after('footer_privacy_url');
            $table->boolean('footer_show_newsletter')->default(true)->after('footer_terms_url');
            $table->boolean('footer_show_services')->default(true)->after('footer_show_newsletter');
        });
    }

    public function down(): void
    {
        Schema::table('site_configurations', function (Blueprint $table) {
            $table->dropColumn([
                'footer_description',
                'footer_quick_links_heading',
                'footer_services_heading',
                'footer_contact_heading',
                'footer_rights',
                'footer_privacy_url',
                'footer_terms_url',
                'footer_show_newsletter',
                'footer_show_services',
            ]);
        });
    }
};
