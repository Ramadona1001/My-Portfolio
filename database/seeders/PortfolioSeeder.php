<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ExperienceItem;
use App\Models\Post;
use App\Models\PricingFeature;
use App\Models\PricingPlan;
use App\Models\HeroStat;
use App\Models\HeroTypingPhrase;
use App\Models\Profile;
use App\Models\ProfileHighlight;
use App\Models\SocialLink;
use App\Models\Project;
use App\Models\ProjectResult;
use App\Models\Service;
use App\Models\ServiceFeature;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\Statistic;
use App\Models\Tag;
use App\Models\TechStackItem;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();
        $this->seedProfile();
        $this->seedProfileHighlights();
        $this->seedHeroStats();
        $this->seedHeroTypingPhrases();
        $this->seedSocialLinks();
        $this->seedStatistics();
        $this->seedServices();
        $this->seedSkills();
        $this->seedTechStack();
        $categories = $this->seedCategories();
        $this->seedProjects($categories);
        $this->seedTestimonials();
        $this->seedExperience();
        $this->seedPricing();
        $this->seedPosts($categories);
    }

    protected function seedSettings(): void
    {
        $settings = [
            'site.name' => ['en' => 'Alex Morgan', 'ar' => 'أليكس مورغان'],
            'site.tagline' => ['en' => 'Full-Stack Developer & Freelance Consultant', 'ar' => 'مطور Full-Stack ومستشار مستقل'],
            'contact.email' => 'hello@alexmorgan.dev',
            'contact.phone' => '+1-555-0123-4567',
            'contact.location' => ['en' => 'San Francisco, CA, USA', 'ar' => 'سان فرancisco، كاليفورنيا، USA'],
            'social.github' => 'https://github.com/alexmorgan',
            'social.linkedin' => 'https://linkedin.com/in/alexmorgan',
            'social.twitter' => 'https://twitter.com/alexmorgan_dev',
            'social.dribbble' => 'https://dribbble.com/alexmorgan',
            'theme.primary' => '#6366f1',
            'theme.secondary' => '#ec4899',
            'analytics.google' => null,
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], [
                'group' => str_contains($key, '.') ? explode('.', $key)[0] : 'general',
                'value' => is_array($value) ? $value : ['default' => $value],
                'type' => is_array($value) ? 'translatable' : 'text',
            ]);
        }
    }

    protected function seedProfile(): void
    {
        Profile::query()->delete();

        Profile::create([
            'name' => ['en' => 'Alex Morgan', 'ar' => 'أليكس مورغان'],
            'brand_initials' => 'AM',
            'job_title' => ['en' => 'Full-Stack Developer & Freelance Consultant', 'ar' => 'مطور Full-Stack ومستشار مستقل'],
            'email' => 'hello@alexmorgan.dev',
            'phone' => '+1 (555) 012-3456',
            'location' => ['en' => 'San Francisco, CA — Remote Worldwide', 'ar' => 'سان فرancisco، كاليفورنيا — عن بُعد عالمياً'],
            'bio_short' => ['en' => 'Premium full-stack developer specializing in modern web applications.', 'ar' => 'مطور full-stack متخصص في تطبيقات الويب الحديثة.'],
            'bio_long' => ['en' => 'I craft premium digital experiences that drive conversions and scale with your business.', 'ar' => 'أصمم تجارب رقمية متميزة تزيد التحويلات وتنمو مع عملك.'],
            'profile_image' => 'assets/images/profile.jpg',
            'about_image' => 'assets/images/about.jpg',
            'cv_path' => 'assets/cv/resume.pdf',
            'availability_badge' => ['en' => 'Available for Freelance Projects', 'ar' => 'متاح للمشاريع الحرة'],
            'about_heading' => ['en' => __('portfolio.about.heading', [], 'en'), 'ar' => __('portfolio.about.heading', [], 'ar')],
            'about_bio_1' => ['en' => __('portfolio.about.bio1', [], 'en'), 'ar' => __('portfolio.about.bio1', [], 'ar')],
            'about_bio_2' => ['en' => __('portfolio.about.bio2', [], 'en'), 'ar' => __('portfolio.about.bio2', [], 'ar')],
            'hero_greeting' => ['en' => __('portfolio.hero.greeting', [], 'en'), 'ar' => __('portfolio.hero.greeting', [], 'ar')],
            'hero_description' => ['en' => __('portfolio.hero.description', [], 'en'), 'ar' => __('portfolio.hero.description', [], 'ar')],
            'hero_hire_label' => ['en' => __('portfolio.hero.hireBtn', [], 'en'), 'ar' => __('portfolio.hero.hireBtn', [], 'ar')],
            'hero_cv_label' => ['en' => __('portfolio.hero.cvBtn', [], 'en'), 'ar' => __('portfolio.hero.cvBtn', [], 'ar')],
            'hero_scroll_label' => ['en' => __('portfolio.hero.scroll', [], 'en'), 'ar' => __('portfolio.hero.scroll', [], 'ar')],
            'experience_years_value' => '10+',
            'experience_years_label' => ['en' => __('portfolio.about.yearsExp', [], 'en'), 'ar' => __('portfolio.about.yearsExp', [], 'ar')],
            'footer_description' => ['en' => __('portfolio.footer.desc', [], 'en'), 'ar' => __('portfolio.footer.desc', [], 'ar')],
            'map_embed_url' => 'https://maps.google.com/maps?q=San+Francisco,+CA&output=embed',
        ]);
    }

    protected function seedProfileHighlights(): void
    {
        ProfileHighlight::query()->delete();

        for ($i = 1; $i <= 4; $i++) {
            ProfileHighlight::create([
                'text' => ['en' => __("portfolio.about.highlight{$i}", [], 'en'), 'ar' => __("portfolio.about.highlight{$i}", [], 'ar')],
                'sort_order' => $i,
            ]);
        }
    }

    protected function seedHeroStats(): void
    {
        HeroStat::query()->delete();

        $items = [
            ['icon' => 'fas fa-code', 'value' => '150+', 'label' => ['en' => 'Projects', 'ar' => 'مشروع']],
            ['icon' => 'fas fa-star', 'value' => '4.9', 'label' => ['en' => 'Rating', 'ar' => 'تقييم']],
            ['icon' => 'fas fa-globe', 'value' => '30+', 'label' => ['en' => 'Countries', 'ar' => 'دولة']],
        ];

        foreach ($items as $index => $item) {
            HeroStat::create([...$item, 'sort_order' => $index + 1]);
        }
    }

    protected function seedHeroTypingPhrases(): void
    {
        HeroTypingPhrase::query()->delete();

        $enPhrases = __('portfolio.hero.typing', [], 'en');
        $arPhrases = __('portfolio.hero.typing', [], 'ar');

        if (is_array($enPhrases)) {
            foreach ($enPhrases as $index => $phrase) {
                HeroTypingPhrase::create([
                    'phrase' => ['en' => $phrase, 'ar' => $arPhrases[$index] ?? $phrase],
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }

    protected function seedSocialLinks(): void
    {
        SocialLink::query()->delete();

        $links = [
            ['platform' => 'GitHub', 'url' => 'https://github.com/alexmorgan', 'icon_class' => 'fab fa-github', 'show_in_hero' => true, 'show_in_contact' => true, 'show_in_footer' => true],
            ['platform' => 'LinkedIn', 'url' => 'https://linkedin.com/in/alexmorgan', 'icon_class' => 'fab fa-linkedin-in', 'show_in_hero' => true, 'show_in_contact' => true, 'show_in_footer' => true],
            ['platform' => 'Twitter', 'url' => 'https://twitter.com/alexmorgan_dev', 'icon_class' => 'fab fa-x-twitter', 'show_in_hero' => true, 'show_in_contact' => true, 'show_in_footer' => true],
            ['platform' => 'Dribbble', 'url' => 'https://dribbble.com/alexmorgan', 'icon_class' => 'fab fa-dribbble', 'show_in_hero' => true, 'show_in_contact' => true, 'show_in_footer' => true],
            ['platform' => 'Behance', 'url' => 'https://behance.net/alexmorgan', 'icon_class' => 'fab fa-behance', 'show_in_hero' => false, 'show_in_contact' => true, 'show_in_footer' => false],
        ];

        foreach ($links as $index => $link) {
            SocialLink::create([...$link, 'sort_order' => $index + 1]);
        }
    }

    protected function seedStatistics(): void
    {
        Statistic::query()->delete();

        $items = [
            ['value' => 150, 'suffix' => '+', 'icon' => 'fas fa-project-diagram', 'label' => ['en' => 'Projects Completed', 'ar' => 'مشروع مكتمل']],
            ['value' => 80, 'suffix' => '+', 'icon' => 'fas fa-users', 'label' => ['en' => 'Happy Clients', 'ar' => 'عميل سعيد']],
            ['value' => 12, 'suffix' => '', 'icon' => 'fas fa-trophy', 'label' => ['en' => 'Awards Won', 'ar' => 'جائزة']],
            ['value' => 500, 'suffix' => '+', 'icon' => 'fas fa-mug-hot', 'label' => ['en' => 'Cups of Coffee', 'ar' => 'كوب قهوة']],
        ];

        foreach ($items as $index => $item) {
            Statistic::create([...$item, 'sort_order' => $index + 1]);
        }
    }

    protected function seedServices(): void
    {
        Service::query()->delete();

        $services = [
            ['slug' => 'web', 'icon' => 'fas fa-code', 'title' => ['en' => 'Web Development', 'ar' => 'تطوير الويب'], 'features' => ['services.web.f1', 'services.web.f2', 'services.web.f3']],
            ['slug' => 'design', 'icon' => 'fas fa-palette', 'title' => ['en' => 'UI/UX Design', 'ar' => 'تصميم UI/UX'], 'features' => ['services.design.f1', 'services.design.f2', 'services.design.f3']],
            ['slug' => 'seo', 'icon' => 'fas fa-chart-line', 'title' => ['en' => 'SEO & Marketing', 'ar' => 'SEO والتسويق'], 'features' => ['services.seo.f1', 'services.seo.f2', 'services.seo.f3']],
            ['slug' => 'mobile', 'icon' => 'fas fa-mobile-alt', 'title' => ['en' => 'Mobile Development', 'ar' => 'تطوير الموبايل'], 'features' => ['services.mobile.f1', 'services.mobile.f2', 'services.mobile.f3']],
            ['slug' => 'cloud', 'icon' => 'fas fa-cloud', 'title' => ['en' => 'Cloud & DevOps', 'ar' => 'السحابة وDevOps'], 'features' => ['services.cloud.f1', 'services.cloud.f2', 'services.cloud.f3']],
            ['slug' => 'consulting', 'icon' => 'fas fa-lightbulb', 'title' => ['en' => 'Tech Consulting', 'ar' => 'استشارات تقنية'], 'features' => ['services.consulting.f1', 'services.consulting.f2', 'services.consulting.f3']],
        ];

        foreach ($services as $index => $data) {
            $service = Service::create([
                'slug' => $data['slug'],
                'icon' => $data['icon'],
                'title' => $data['title'],
                'description' => [
                    'en' => __("portfolio.services.{$data['slug']}.desc", [], 'en'),
                    'ar' => __("portfolio.services.{$data['slug']}.desc", [], 'ar'),
                ],
                'sort_order' => $index + 1,
                'is_published' => true,
            ]);

            foreach ($data['features'] as $featureIndex => $featureKey) {
                ServiceFeature::create([
                    'service_id' => $service->id,
                    'text' => [
                        'en' => __("portfolio.{$featureKey}", [], 'en'),
                        'ar' => __("portfolio.{$featureKey}", [], 'ar'),
                    ],
                    'sort_order' => $featureIndex + 1,
                ]);
            }
        }
    }

    protected function seedSkills(): void
    {
        Skill::query()->delete();

        $technical = [
            ['name' => ['en' => 'JavaScript / TypeScript', 'ar' => 'JavaScript / TypeScript'], 'percent' => 95],
            ['name' => ['en' => 'React / Next.js', 'ar' => 'React / Next.js'], 'percent' => 92],
            ['name' => ['en' => 'Node.js / PHP / Laravel', 'ar' => 'Node.js / PHP / Laravel'], 'percent' => 90],
            ['name' => ['en' => 'UI/UX Design', 'ar' => 'UI/UX Design'], 'percent' => 88],
            ['name' => ['en' => 'Cloud & DevOps', 'ar' => 'Cloud & DevOps'], 'percent' => 85],
            ['name' => ['en' => 'SEO & Analytics', 'ar' => 'SEO & Analytics'], 'percent' => 87],
        ];

        foreach ($technical as $index => $skill) {
            Skill::create([...$skill, 'type' => 'technical', 'sort_order' => $index + 1]);
        }

        $softKeys = ['communication', 'problem', 'leadership', 'creativity', 'time', 'adaptability'];
        foreach ($softKeys as $index => $key) {
            Skill::create([
                'type' => 'soft',
                'name' => [
                    'en' => __("portfolio.skills.{$key}", [], 'en'),
                    'ar' => __("portfolio.skills.{$key}", [], 'ar'),
                ],
                'percent' => 90 - ($index * 2),
                'sort_order' => $index + 1,
            ]);
        }
    }

    protected function seedTechStack(): void
    {
        TechStackItem::query()->delete();

        $items = [
            ['icon_class' => 'fab fa-react', 'title' => 'React'],
            ['icon_class' => 'fab fa-node-js', 'title' => 'Node.js'],
            ['icon_class' => 'fab fa-laravel', 'title' => 'Laravel'],
            ['icon_class' => 'fab fa-aws', 'title' => 'AWS'],
            ['icon_class' => 'fab fa-docker', 'title' => 'Docker'],
            ['icon_class' => 'fab fa-figma', 'title' => 'Figma'],
            ['icon_class' => 'fab fa-python', 'title' => 'Python'],
            ['icon_class' => 'fab fa-vuejs', 'title' => 'Vue.js'],
            ['icon_class' => 'fab fa-git-alt', 'title' => 'Git'],
            ['icon_class' => 'fab fa-sass', 'title' => 'Sass'],
        ];

        foreach ($items as $index => $item) {
            TechStackItem::create([...$item, 'sort_order' => $index + 1]);
        }
    }

    protected function seedCategories(): array
    {
        Category::query()->delete();

        return [
            'web' => Category::create(['slug' => 'web', 'name' => ['en' => 'Web App', 'ar' => 'تطبيق ويب'], 'type' => 'project', 'sort_order' => 1]),
            'design' => Category::create(['slug' => 'design', 'name' => ['en' => 'Design', 'ar' => 'تصميم'], 'type' => 'project', 'sort_order' => 2]),
            'mobile' => Category::create(['slug' => 'mobile', 'name' => ['en' => 'Mobile', 'ar' => 'موبايل'], 'type' => 'project', 'sort_order' => 3]),
            'dev' => Category::create(['slug' => 'dev', 'name' => ['en' => 'Development', 'ar' => 'تطوير'], 'type' => 'blog', 'sort_order' => 4]),
            'seo' => Category::create(['slug' => 'seo', 'name' => ['en' => 'SEO', 'ar' => 'SEO'], 'type' => 'blog', 'sort_order' => 5]),
        ];
    }

    protected function seedProjects(array $categories): void
    {
        Project::query()->forceDelete();
        Tag::query()->delete();

        $projects = [
            ['slug' => 'fintrack-pro', 'prefix' => 'fintrack', 'category' => 'web', 'year' => '2025', 'image' => 'project-1.jpg', 'tags' => ['React', 'Node.js', 'MongoDB']],
            ['slug' => 'luxebrand', 'prefix' => 'luxebrand', 'category' => 'design', 'year' => '2025', 'image' => 'project-2.jpg', 'tags' => ['Next.js', 'Three.js', 'Stripe']],
            ['slug' => 'healthpulse', 'prefix' => 'healthpulse', 'category' => 'mobile', 'year' => '2024', 'image' => 'project-3.jpg', 'tags' => ['React Native', 'Firebase', 'HealthKit']],
            ['slug' => 'cloudsync', 'prefix' => 'cloudsync', 'category' => 'web', 'year' => '2024', 'image' => 'project-4.jpg', 'tags' => ['Vue.js', 'GraphQL', 'AWS']],
            ['slug' => 'artistry-hub', 'prefix' => 'artistry', 'category' => 'design', 'year' => '2024', 'image' => 'project-5.jpg', 'tags' => ['Figma', 'WordPress', 'PHP']],
            ['slug' => 'foodiego', 'prefix' => 'foodiego', 'category' => 'mobile', 'year' => '2025', 'image' => 'project-6.jpg', 'tags' => ['Flutter', 'Node.js', 'Redis']],
        ];

        $created = [];

        foreach ($projects as $index => $data) {
            $prefix = $data['prefix'];
            $project = Project::create([
                'slug' => $data['slug'],
                'category_id' => $categories[$data['category']]->id,
                'title' => [
                    'en' => __("portfolio.project.{$prefix}.title", [], 'en') !== "portfolio.project.{$prefix}.title"
                        ? __("portfolio.project.{$prefix}.title", [], 'en')
                        : ucwords(str_replace('-', ' ', $data['slug'])),
                    'ar' => __("portfolio.project.{$prefix}.title", [], 'ar'),
                ],
                'short_description' => [
                    'en' => __("portfolio.portfolio.p".($index + 1).'.desc', [], 'en'),
                    'ar' => __("portfolio.portfolio.p".($index + 1).'.desc', [], 'ar'),
                ],
                'overview' => ['en' => __("portfolio.project.{$prefix}.overview", [], 'en'), 'ar' => __("portfolio.project.{$prefix}.overview", [], 'ar')],
                'challenge' => ['en' => __("portfolio.project.{$prefix}.challenge", [], 'en'), 'ar' => __("portfolio.project.{$prefix}.challenge", [], 'ar')],
                'solution' => ['en' => __("portfolio.project.{$prefix}.solution", [], 'en'), 'ar' => __("portfolio.project.{$prefix}.solution", [], 'ar')],
                'results_summary' => ['en' => __("portfolio.project.{$prefix}.results", [], 'en'), 'ar' => __("portfolio.project.{$prefix}.results", [], 'ar')],
                'feature_1' => ['en' => __("portfolio.project.{$prefix}.f1", [], 'en'), 'ar' => __("portfolio.project.{$prefix}.f1", [], 'ar')],
                'feature_2' => ['en' => __("portfolio.project.{$prefix}.f2", [], 'en'), 'ar' => __("portfolio.project.{$prefix}.f2", [], 'ar')],
                'feature_3' => ['en' => __("portfolio.project.{$prefix}.f3", [], 'en'), 'ar' => __("portfolio.project.{$prefix}.f3", [], 'ar')],
                'feature_4' => ['en' => __("portfolio.project.{$prefix}.f4", [], 'en'), 'ar' => __("portfolio.project.{$prefix}.f4", [], 'ar')],
                'client' => ['en' => __("portfolio.project.{$prefix}.client", [], 'en'), 'ar' => __("portfolio.project.{$prefix}.client", [], 'ar')],
                'duration' => ['en' => __("portfolio.project.{$prefix}.duration", [], 'en'), 'ar' => __("portfolio.project.{$prefix}.duration", [], 'ar')],
                'role' => ['en' => __("portfolio.project.{$prefix}.role", [], 'en'), 'ar' => __("portfolio.project.{$prefix}.role", [], 'ar')],
                'industry' => ['en' => __("portfolio.project.{$prefix}.industry", [], 'en'), 'ar' => __("portfolio.project.{$prefix}.industry", [], 'ar')],
                'year' => $data['year'],
                'demo_url' => 'https://demo.example.com/'.$data['slug'],
                'github_url' => 'https://github.com/alexmorgan/'.$data['slug'],
                'card_image' => 'assets/images/portfolio/'.$data['image'],
                'featured_image' => 'assets/images/portfolio/'.$data['image'],
                'sort_order' => $index + 1,
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now(),
            ]);

            foreach ($data['tags'] as $tagName) {
                $tag = Tag::firstOrCreate(['slug' => str($tagName)->slug()], ['name' => $tagName]);
                $project->tags()->attach($tag);
            }

            for ($r = 1; $r <= 3; $r++) {
                ProjectResult::create([
                    'project_id' => $project->id,
                    'value' => ['en' => __("portfolio.project.{$prefix}.r{$r}v", [], 'en'), 'ar' => __("portfolio.project.{$prefix}.r{$r}v", [], 'ar')],
                    'label' => ['en' => __("portfolio.project.{$prefix}.r{$r}l", [], 'en'), 'ar' => __("portfolio.project.{$prefix}.r{$r}l", [], 'ar')],
                    'sort_order' => $r,
                ]);
            }

            $created[$data['slug']] = $project;
        }

        $relatedMap = [
            'fintrack-pro' => ['cloudsync', 'luxebrand'],
            'luxebrand' => ['artistry-hub', 'fintrack-pro'],
            'healthpulse' => ['foodiego', 'cloudsync'],
            'cloudsync' => ['fintrack-pro', 'healthpulse'],
            'artistry-hub' => ['luxebrand', 'foodiego'],
            'foodiego' => ['healthpulse', 'cloudsync'],
        ];

        foreach ($relatedMap as $slug => $relatedSlugs) {
            foreach ($relatedSlugs as $sort => $relatedSlug) {
                $created[$slug]->relatedProjects()->attach($created[$relatedSlug]->id, ['sort_order' => $sort + 1]);
            }
        }
    }

    protected function seedTestimonials(): void
    {
        Testimonial::query()->delete();

        for ($i = 1; $i <= 3; $i++) {
            Testimonial::create([
                'quote' => ['en' => __("portfolio.testimonials.t{$i}.text", [], 'en'), 'ar' => __("portfolio.testimonials.t{$i}.text", [], 'ar')],
                'author_name' => ['Sarah Chen', 'Marcus Johnson', 'Emily Rodriguez'][$i - 1],
                'author_role' => ['en' => __("portfolio.testimonials.t{$i}.role", [], 'en'), 'ar' => __("portfolio.testimonials.t{$i}.role", [], 'ar')],
                'author_image' => 'assets/images/testimonials/client-'.$i.'.jpg',
                'rating' => 5,
                'sort_order' => $i,
                'is_published' => true,
            ]);
        }
    }

    protected function seedExperience(): void
    {
        ExperienceItem::query()->delete();

        for ($i = 1; $i <= 4; $i++) {
            ExperienceItem::create([
                'type' => 'work',
                'date_display' => ['2022 - Present', '2019 - 2022', '2016 - 2019', '2014 - 2016'][$i - 1],
                'title' => ['en' => __("portfolio.experience.e{$i}.title", [], 'en'), 'ar' => __("portfolio.experience.e{$i}.title", [], 'ar')],
                'organization' => ['TechVentures Inc.', 'Digital Agency Co.', 'WebStudio Pro', 'StartupHub'][$i - 1],
                'description' => ['en' => __("portfolio.experience.e{$i}.desc", [], 'en'), 'ar' => __("portfolio.experience.e{$i}.desc", [], 'ar')],
                'sort_order' => $i,
            ]);
        }

        ExperienceItem::create([
            'type' => 'education',
            'date_display' => '2010 - 2014',
            'title' => ['en' => __('portfolio.experience.edu.title', [], 'en'), 'ar' => __('portfolio.experience.edu.title', [], 'ar')],
            'organization' => 'Stanford University',
            'description' => ['en' => __('portfolio.experience.edu.desc', [], 'en'), 'ar' => __('portfolio.experience.edu.desc', [], 'ar')],
            'sort_order' => 5,
        ]);
    }

    protected function seedPricing(): void
    {
        PricingPlan::query()->delete();

        $plans = [
            ['slug' => 'starter', 'price' => 999, 'popular' => false],
            ['slug' => 'pro', 'price' => 2499, 'popular' => true],
            ['slug' => 'enterprise', 'price' => 4999, 'popular' => false],
        ];

        foreach ($plans as $index => $planData) {
            $plan = PricingPlan::create([
                'slug' => $planData['slug'],
                'title' => ['en' => __("portfolio.pricing.{$planData['slug']}.title", [], 'en'), 'ar' => __("portfolio.pricing.{$planData['slug']}.title", [], 'ar')],
                'description' => ['en' => __("portfolio.pricing.{$planData['slug']}.desc", [], 'en'), 'ar' => __("portfolio.pricing.{$planData['slug']}.desc", [], 'ar')],
                'price' => $planData['price'],
                'period_label' => ['en' => __('portfolio.pricing.perProject', [], 'en'), 'ar' => __('portfolio.pricing.perProject', [], 'ar')],
                'is_popular' => $planData['popular'],
                'sort_order' => $index + 1,
                'is_published' => true,
            ]);

            for ($f = 1; $f <= 6; $f++) {
                PricingFeature::create([
                    'pricing_plan_id' => $plan->id,
                    'text' => ['en' => __("portfolio.pricing.{$planData['slug']}.f{$f}", [], 'en'), 'ar' => __("portfolio.pricing.{$planData['slug']}.f{$f}", [], 'ar')],
                    'sort_order' => $f,
                ]);
            }
        }
    }

    protected function seedPosts(array $categories): void
    {
        Post::query()->forceDelete();

        $posts = [
            ['slug' => 'modern-web-performance', 'prefix' => 'blog1', 'category' => 'dev', 'image' => 'blog-1.jpg', 'date' => '2026-05-15', 'read' => 8],
            ['slug' => 'ui-design-trends', 'prefix' => 'blog2', 'category' => 'design', 'image' => 'blog-2.jpg', 'date' => '2026-04-28', 'read' => 6],
            ['slug' => 'seo-strategies-freelancers', 'prefix' => 'blog3', 'category' => 'seo', 'image' => 'blog-3.jpg', 'date' => '2026-04-10', 'read' => 7],
        ];

        $created = [];

        foreach ($posts as $index => $data) {
            $prefix = $data['prefix'];
            $post = Post::create([
                'slug' => $data['slug'],
                'category_id' => $categories[$data['category']]->id,
                'author_name' => 'Alex Morgan',
                'author_image' => 'assets/images/profile.jpg',
                'title' => ['en' => __("portfolio.blog.{$prefix}.title", [], 'en'), 'ar' => __("portfolio.blog.{$prefix}.title", [], 'ar')],
                'excerpt' => ['en' => __("portfolio.blog.a".($index + 1).'.desc', [], 'en'), 'ar' => __("portfolio.blog.a".($index + 1).'.desc', [], 'ar')],
                'intro' => ['en' => __("portfolio.blog.{$prefix}.intro", [], 'en'), 'ar' => __("portfolio.blog.{$prefix}.intro", [], 'ar')],
                'heading_1' => ['en' => __("portfolio.blog.{$prefix}.h1", [], 'en'), 'ar' => __("portfolio.blog.{$prefix}.h1", [], 'ar')],
                'heading_2' => ['en' => __("portfolio.blog.{$prefix}.h2", [], 'en'), 'ar' => __("portfolio.blog.{$prefix}.h2", [], 'ar')],
                'paragraph_1' => ['en' => __("portfolio.blog.{$prefix}.p1", [], 'en'), 'ar' => __("portfolio.blog.{$prefix}.p1", [], 'ar')],
                'paragraph_2' => ['en' => __("portfolio.blog.{$prefix}.p2", [], 'en'), 'ar' => __("portfolio.blog.{$prefix}.p2", [], 'ar')],
                'paragraph_3' => ['en' => __("portfolio.blog.{$prefix}.p3", [], 'en'), 'ar' => __("portfolio.blog.{$prefix}.p3", [], 'ar')],
                'paragraph_4' => ['en' => __("portfolio.blog.{$prefix}.p4", [], 'en'), 'ar' => __("portfolio.blog.{$prefix}.p4", [], 'ar')],
                'list_item_1' => ['en' => __("portfolio.blog.{$prefix}.l1", [], 'en'), 'ar' => __("portfolio.blog.{$prefix}.l1", [], 'ar')],
                'list_item_2' => ['en' => __("portfolio.blog.{$prefix}.l2", [], 'en'), 'ar' => __("portfolio.blog.{$prefix}.l2", [], 'ar')],
                'list_item_3' => ['en' => __("portfolio.blog.{$prefix}.l3", [], 'en'), 'ar' => __("portfolio.blog.{$prefix}.l3", [], 'ar')],
                'quote' => ['en' => __("portfolio.blog.{$prefix}.quote", [], 'en'), 'ar' => __("portfolio.blog.{$prefix}.quote", [], 'ar')],
                'read_time_label' => ['en' => __("portfolio.blog.{$prefix}.readTime", [], 'en'), 'ar' => __("portfolio.blog.{$prefix}.readTime", [], 'ar')],
                'featured_image' => 'assets/images/blog/'.$data['image'],
                'read_time_minutes' => $data['read'],
                'published_at' => $data['date'],
                'is_published' => true,
            ]);

            for ($t = 1; $t <= 3; $t++) {
                $tagName = __("portfolio.blog.{$prefix}.tag{$t}", [], 'en');
                if ($tagName !== "portfolio.blog.{$prefix}.tag{$t}") {
                    $tag = Tag::firstOrCreate(['slug' => str($tagName)->slug()], ['name' => $tagName]);
                    $post->tags()->attach($tag);
                }
            }

            $created[$data['slug']] = $post;
        }

        $relatedMap = [
            'modern-web-performance' => ['ui-design-trends', 'seo-strategies-freelancers'],
            'ui-design-trends' => ['modern-web-performance', 'seo-strategies-freelancers'],
            'seo-strategies-freelancers' => ['modern-web-performance', 'ui-design-trends'],
        ];

        foreach ($relatedMap as $slug => $relatedSlugs) {
            foreach ($relatedSlugs as $sort => $relatedSlug) {
                $created[$slug]->relatedPosts()->attach($created[$relatedSlug]->id, ['sort_order' => $sort + 1]);
            }
        }
    }
}
