<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\SiteConfiguration;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        SiteConfiguration::query()->delete();

        SiteConfiguration::create([
            'meta_title' => [
                'en' => 'Ahmed Ramadan | Full Stack Developer | Web & Mobile Solutions',
                'ar' => 'أحمد رمضان | مطور Full Stack | حلول الويب والموبايل',
            ],
            'meta_description' => [
                'en' => 'Ahmed Ramadan is a Full Stack Developer with 10+ years of experience building scalable web applications, mobile apps, e-commerce platforms, and enterprise solutions using modern technologies.',
                'ar' => 'أحمد رمضان مطور Full Stack يمتلك خبرة تزيد عن عشر سنوات في تطوير تطبيقات الويب والموبايل والمتاجر الإلكترونية والأنظمة المؤسسية باستخدام أحدث التقنيات.',
            ],
            'meta_keywords' => [
                'en' => 'Ahmed Ramadan, full stack developer, web developer, mobile apps, Laravel, React, Flutter, WordPress, e-commerce, portfolio',
                'ar' => 'أحمد رمضان, مطور full stack, مطور ويب, تطبيقات موبايل, Laravel, React, Flutter, WordPress, تجارة إلكترونية',
            ],
            'og_title' => [
                'en' => 'Ahmed Ramadan | Full Stack Developer',
                'ar' => 'أحمد رمضان | مطور Full Stack',
            ],
            'og_description' => [
                'en' => 'Scalable web and mobile solutions for startups, enterprises, and freelance clients.',
                'ar' => 'حلول ويب وموبايل قابلة للتوسع للشركات الناشئة والمؤسسات والعملاء المستقلين.',
            ],
            'twitter_title' => [
                'en' => 'Ahmed Ramadan | Full Stack Developer',
                'ar' => 'أحمد رمضان | مطور Full Stack',
            ],
            'twitter_description' => [
                'en' => 'Building digital products that solve real problems.',
                'ar' => 'أصنع حلولاً رقمية تحل مشكلات حقيقية.',
            ],
            'robots' => 'index, follow',
            'loader_enabled' => true,
            'loader_tag' => [
                'en' => '// initializing developer environment',
                'ar' => '// تهيئة بيئة المطور',
            ],
            'loader_brand' => [
                'en' => 'Ramadona',
                'ar' => 'Ramadona',
            ],
            'loader_status' => [
                'en' => 'Compiling modules...',
                'ar' => 'جاري تجميع الوحدات...',
            ],
            'brand_initials' => 'AR',
            'use_logo' => false,
            'nav_hire_label' => [
                'en' => 'Hire Me',
                'ar' => 'وظّفني',
            ],
            'footer_description' => [
                'en' => 'I design and develop scalable web and mobile solutions that help businesses grow and create meaningful digital experiences.',
                'ar' => 'أصمم وأطور حلول ويب وموبايل قابلة للتوسع تساعد الشركات على النمو وبناء تجارب رقمية مميزة.',
            ],
            'footer_quick_links_heading' => [
                'en' => 'Quick Links',
                'ar' => 'روابط سريعة',
            ],
            'footer_services_heading' => [
                'en' => 'Services',
                'ar' => 'الخدمات',
            ],
            'footer_contact_heading' => [
                'en' => 'Contact Info',
                'ar' => 'معلومات التواصل',
            ],
            'footer_rights' => [
                'en' => 'All rights reserved.',
                'ar' => 'جميع الحقوق محفوظة.',
            ],
            'footer_show_newsletter' => true,
            'footer_show_services' => true,
            'footer_privacy_url' => 'privacy-policy',
            'footer_terms_url' => 'terms-and-conditions',
        ]);

        $this->seedMainMenu();
        $this->seedFooterMenu();
    }

    protected function seedMainMenu(): void
    {
        MenuItem::query()->whereHas('menu', fn ($q) => $q->where('location', 'main'))->delete();

        $menu = Menu::query()->firstOrCreate(
            ['location' => 'main'],
            ['name' => 'Main Navigation', 'is_active' => true]
        );

        $items = [
            ['en' => 'Home', 'ar' => 'الرئيسية', 'url' => '#hero'],
            ['en' => 'About', 'ar' => 'نبذة', 'url' => '#about'],
            ['en' => 'Services', 'ar' => 'الخدمات', 'url' => '#services'],
            ['en' => 'Skills', 'ar' => 'المهارات', 'url' => '#skills'],
            ['en' => 'Portfolio', 'ar' => 'الأعمال', 'url' => '#portfolio'],
            ['en' => 'Experience', 'ar' => 'الخبرة', 'url' => '#experience'],
            ['en' => 'Blog', 'ar' => 'المدونة', 'url' => '#blog'],
            ['en' => 'Contact', 'ar' => 'تواصل', 'url' => '#contact'],
        ];

        foreach ($items as $index => $item) {
            MenuItem::create([
                'menu_id' => $menu->id,
                'label' => ['en' => $item['en'], 'ar' => $item['ar']],
                'url' => $item['url'],
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }

    protected function seedFooterMenu(): void
    {
        MenuItem::query()->whereHas('menu', fn ($q) => $q->where('location', 'footer'))->delete();

        $menu = Menu::query()->firstOrCreate(
            ['location' => 'footer'],
            ['name' => 'Footer Quick Links', 'is_active' => true]
        );

        $items = [
            ['en' => 'About', 'ar' => 'نبذة', 'url' => '#about'],
            ['en' => 'Services', 'ar' => 'الخدمات', 'url' => '#services'],
            ['en' => 'Portfolio', 'ar' => 'الأعمال', 'url' => '#portfolio'],
            ['en' => 'Blog', 'ar' => 'المدونة', 'url' => '#blog'],
            ['en' => 'Contact', 'ar' => 'تواصل', 'url' => '#contact'],
        ];

        foreach ($items as $index => $item) {
            MenuItem::create([
                'menu_id' => $menu->id,
                'label' => ['en' => $item['en'], 'ar' => $item['ar']],
                'url' => $item['url'],
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }
}
