<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ExperienceItem;
use App\Models\HeroStat;
use App\Models\HeroTypingPhrase;
use App\Models\HomepageSection;
use App\Models\Post;
use App\Models\PricingFeature;
use App\Models\PricingPlan;
use App\Models\Profile;
use App\Models\ProfileHighlight;
use App\Models\Project;
use App\Models\ProjectResult;
use App\Models\Service;
use App\Models\ServiceFeature;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\Statistic;
use App\Models\Tag;
use App\Models\TechStackItem;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class WebsiteContentSeeder extends Seeder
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
        $this->seedHomepageSections();
        $this->seedTestimonials();
        $this->seedExperience();
        $this->seedPricing();
        $this->seedPosts($categories);
    }

    protected function seedSettings(): void
    {
        $settings = [
            'site.name' => ['en' => 'Ahmed Ramadan', 'ar' => 'أحمد رمضان'],
            'site.tagline' => ['en' => 'Full Stack Developer', 'ar' => 'مطور Full Stack'],
            'contact.email' => 'hello@ahmedramadan.dev',
            'contact.phone' => '+20-100-000-0000',
            'contact.location' => ['en' => 'Remote Worldwide', 'ar' => 'عن بُعد — عالمياً'],
            'social.github' => 'https://github.com/ahmedramadan',
            'social.linkedin' => 'https://linkedin.com/in/ahmedramadan',
            'social.twitter' => 'https://twitter.com/ahmedramadan',
            'social.dribbble' => null,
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
            'name' => ['en' => 'Ahmed Ramadan', 'ar' => 'أحمد رمضان'],
            'brand_initials' => 'AR',
            'job_title' => ['en' => 'Senior Full Stack Developer & Team Lead', 'ar' => 'مطور Full Stack أول وقائد فريق'],
            'email' => 'hello@ahmedramadan.dev',
            'phone' => '+20 100 000 0000',
            'location' => ['en' => 'Remote Worldwide', 'ar' => 'عن بُعد — عالمياً'],
            'bio_short' => [
                'en' => 'I design and develop scalable web and mobile solutions that combine strong engineering with exceptional user experiences.',
                'ar' => 'أقوم بتصميم وتطوير تطبيقات الويب والموبايل القابلة للتوسع، مع التركيز على بناء حلول تقنية تجمع بين الأداء العالي وتجربة المستخدم المتميزة.',
            ],
            'bio_long' => [
                'en' => 'Since 2015, I have worked across startups, enterprises, remote teams, and freelance projects, delivering products that help businesses grow, automate operations, and create meaningful digital experiences.',
                'ar' => 'منذ عام 2015 عملت مع شركات ناشئة ومؤسسات مختلفة وعملاء مستقلين، وأسهمت في تطوير منتجات رقمية تساعد الشركات على النمو وتحسين عملياتها وتحويل الأفكار إلى حلول عملية ومستدامة.',
            ],
            'profile_image' => 'assets/images/profile.jpg',
            'about_image' => 'assets/images/about.jpg',
            'cv_path' => 'assets/cv/resume.pdf',
            'availability_badge' => [
                'en' => 'Full Stack Developer',
                'ar' => 'مطور تطبيقات Full Stack',
            ],
            'about_heading' => ['en' => 'About Me', 'ar' => 'نبذة عني'],
            'about_bio_1' => [
                'en' => 'I am a Full Stack Developer with over 10 years of experience in building modern web applications, e-commerce platforms, enterprise systems, and mobile solutions. I specialize in delivering scalable architectures, clean code, and user-focused products using technologies such as Laravel, PHP, React, Flutter, WordPress, and cloud-based infrastructures.',
                'ar' => 'أمتلك أكثر من عشر سنوات من الخبرة في تطوير تطبيقات الويب الحديثة، والمتاجر الإلكترونية، والأنظمة المؤسسية، وتطبيقات الهواتف الذكية. أتخصص في بناء حلول تقنية قابلة للتوسع تعتمد على أفضل الممارسات الهندسية وتجارب المستخدم المتميزة باستخدام تقنيات مثل Laravel وPHP وReact وFlutter وWordPress والبنية السحابية الحديثة.',
            ],
            'about_bio_2' => [
                'en' => 'Throughout my career, I have worked in full-time positions, remote environments, and freelance projects, allowing me to understand diverse business requirements and transform them into efficient technical solutions. I believe that technology should simplify complexity and create tangible value for both businesses and users.',
                'ar' => 'عملت خلال مسيرتي المهنية ضمن شركات مختلفة، وفرق عمل عن بُعد، ومشروعات مستقلة، مما منحني خبرة واسعة في فهم احتياجات الأعمال وتحويلها إلى حلول تقنية فعالة تحقق نتائج ملموسة وقابلة للنمو.',
            ],
            'hero_greeting' => [
                'en' => 'Building Digital Products That Solve Real Problems',
                'ar' => 'أصنع حلولاً رقمية تحل مشكلات حقيقية',
            ],
            'hero_description' => [
                'en' => 'I design and develop scalable web and mobile solutions that combine strong engineering with exceptional user experiences. Since 2015, I have worked across startups, enterprises, remote teams, and freelance projects, delivering products that help businesses grow, automate operations, and create meaningful digital experiences. My passion for continuous learning and problem-solving allows me to adapt quickly and turn ideas into reliable, high-quality solutions.',
                'ar' => 'أقوم بتصميم وتطوير تطبيقات الويب والموبايل القابلة للتوسع، مع التركيز على بناء حلول تقنية تجمع بين الأداء العالي وتجربة المستخدم المتميزة. منذ عام 2015 عملت مع شركات ناشئة ومؤسسات مختلفة وعملاء مستقلين، وأسهمت في تطوير منتجات رقمية تساعد الشركات على النمو وتحسين عملياتها وتحويل الأفكار إلى حلول عملية ومستدامة. الشغف بالتعلم المستمر وحل المشكلات يمثلان جزءًا أساسيًا من رحلتي المهنية.',
            ],
            'hero_hire_label' => ['en' => 'View My Work', 'ar' => 'عرض أعمالي'],
            'hero_cv_label' => ['en' => 'Download CV', 'ar' => 'تحميل السيرة الذاتية'],
            'hero_scroll_label' => ['en' => 'Scroll Down', 'ar' => 'مرر للأسفل'],
            'experience_years_value' => '10+',
            'experience_years_label' => [
                'en' => 'Years of Professional Experience',
                'ar' => 'سنوات من الخبرة المهنية',
            ],
            'footer_description' => [
                'en' => 'I design and develop scalable web and mobile solutions that help businesses grow and create meaningful digital experiences.',
                'ar' => 'أصمم وأطور حلول ويب وموبايل قابلة للتوسع تساعد الشركات على النمو وبناء تجارب رقمية مميزة.',
            ],
            'map_embed_url' => null,
        ]);
    }

    protected function seedProfileHighlights(): void
    {
        ProfileHighlight::query()->delete();

        $highlights = [
            ['en' => '280+ Successfully Delivered Projects', 'ar' => 'تنفيذ أكثر من 280 مشروعًا بنجاح'],
            ['en' => '200+ Satisfied Clients', 'ar' => 'خدمة أكثر من 200 عميل'],
            ['en' => 'Full-Time, Remote, and Freelance Experience', 'ar' => 'خبرة في العمل المكتبي وعن بُعد والعمل الحر'],
            ['en' => 'Technical Leadership and Product Development Expertise', 'ar' => 'خبرة في القيادة التقنية وتطوير المنتجات الرقمية'],
            ['en' => 'Strong Background in Web, Mobile, E-Commerce, and Enterprise Solutions', 'ar' => 'تخصص في أنظمة الويب والموبايل والتجارة الإلكترونية وحلول المؤسسات'],
        ];

        foreach ($highlights as $index => $text) {
            ProfileHighlight::create([
                'text' => $text,
                'sort_order' => $index + 1,
            ]);
        }
    }

    protected function seedHeroStats(): void
    {
        HeroStat::query()->delete();

        $items = [
            ['icon' => 'fas fa-code', 'value' => '280+', 'label' => ['en' => 'Projects', 'ar' => 'مشروع']],
            ['icon' => 'fas fa-users', 'value' => '200+', 'label' => ['en' => 'Clients', 'ar' => 'عميل']],
            ['icon' => 'fas fa-calendar-check', 'value' => '10+', 'label' => ['en' => 'Years', 'ar' => 'سنوات']],
        ];

        foreach ($items as $index => $item) {
            HeroStat::create([...$item, 'sort_order' => $index + 1]);
        }
    }

    protected function seedHeroTypingPhrases(): void
    {
        HeroTypingPhrase::query()->delete();

        $phrases = [
            ['en' => 'Senior Full Stack Developer', 'ar' => 'مطور Full Stack أول'],
            ['en' => 'Team Lead', 'ar' => 'قائد فريق'],
            ['en' => 'Web Development', 'ar' => 'تطوير الويب'],
            ['en' => 'Mobile Apps', 'ar' => 'تطبيقات الموبايل'],
            ['en' => 'E-Commerce', 'ar' => 'التجارة الإلكترونية'],
            ['en' => 'WordPress', 'ar' => 'WordPress'],
            ['en' => 'APIs & Integrations', 'ar' => 'واجهات برمجة التطبيقات'],
            ['en' => 'UI/UX', 'ar' => 'UI/UX'],
            ['en' => 'Technical Consulting', 'ar' => 'الاستشارات التقنية'],
        ];

        foreach ($phrases as $index => $phrase) {
            HeroTypingPhrase::create([
                'phrase' => $phrase,
                'sort_order' => $index + 1,
            ]);
        }
    }

    protected function seedSocialLinks(): void
    {
        SocialLink::query()->delete();

        $links = [
            ['platform' => 'GitHub', 'url' => 'https://github.com/ahmedramadan', 'icon_class' => 'fab fa-github', 'show_in_hero' => true, 'show_in_contact' => true, 'show_in_footer' => true],
            ['platform' => 'LinkedIn', 'url' => 'https://linkedin.com/in/ahmedramadan', 'icon_class' => 'fab fa-linkedin-in', 'show_in_hero' => true, 'show_in_contact' => true, 'show_in_footer' => true],
            ['platform' => 'Twitter', 'url' => 'https://twitter.com/ahmedramadan', 'icon_class' => 'fab fa-x-twitter', 'show_in_hero' => true, 'show_in_contact' => true, 'show_in_footer' => true],
        ];

        foreach ($links as $index => $link) {
            SocialLink::create([...$link, 'sort_order' => $index + 1]);
        }
    }

    protected function seedStatistics(): void
    {
        Statistic::query()->delete();

        $items = [
            ['value' => 280, 'suffix' => '+', 'icon' => 'fas fa-project-diagram', 'label' => ['en' => 'Projects Delivered', 'ar' => 'مشروع منفذ']],
            ['value' => 200, 'suffix' => '+', 'icon' => 'fas fa-users', 'label' => ['en' => 'Satisfied Clients', 'ar' => 'عميل راضٍ']],
            ['value' => 10, 'suffix' => '+', 'icon' => 'fas fa-briefcase', 'label' => ['en' => 'Years Experience', 'ar' => 'سنوات خبرة']],
            ['value' => 7, 'suffix' => '', 'icon' => 'fas fa-layer-group', 'label' => ['en' => 'Core Services', 'ar' => 'خدمات أساسية']],
        ];

        foreach ($items as $index => $item) {
            Statistic::create([...$item, 'sort_order' => $index + 1]);
        }
    }

    protected function seedServices(): void
    {
        ServiceFeature::query()->delete();
        Service::query()->forceDelete();

        $services = [
            [
                'slug' => 'web-applications',
                'icon' => 'fas fa-code',
                'title' => ['en' => 'Web Application Development', 'ar' => 'تطوير تطبيقات الويب'],
                'description' => [
                    'en' => 'Designing and building scalable, secure, and high-performance web applications tailored to business requirements.',
                    'ar' => 'تصميم وتطوير تطبيقات ويب حديثة وآمنة وقابلة للتوسع بما يتناسب مع احتياجات الأعمال المختلفة.',
                ],
            ],
            [
                'slug' => 'mobile-applications',
                'icon' => 'fas fa-mobile-alt',
                'title' => ['en' => 'Mobile Application Development', 'ar' => 'تطوير تطبيقات الهواتف الذكية'],
                'description' => [
                    'en' => 'Developing cross-platform mobile applications that deliver seamless experiences across Android and iOS devices.',
                    'ar' => 'إنشاء تطبيقات متعددة المنصات توفر تجربة استخدام سلسة على أجهزة أندرويد وiOS.',
                ],
            ],
            [
                'slug' => 'ecommerce',
                'icon' => 'fas fa-shopping-cart',
                'title' => ['en' => 'E-Commerce Solutions', 'ar' => 'حلول التجارة الإلكترونية'],
                'description' => [
                    'en' => 'Building custom online stores, multi-vendor marketplaces, payment integrations, and advanced commerce systems.',
                    'ar' => 'تطوير المتاجر الإلكترونية ومنصات البائعين المتعددين وأنظمة الدفع والحلول التجارية المتقدمة.',
                ],
            ],
            [
                'slug' => 'wordpress',
                'icon' => 'fab fa-wordpress',
                'title' => ['en' => 'WordPress Development', 'ar' => 'تطوير مواقع WordPress'],
                'description' => [
                    'en' => 'Creating professional WordPress websites, custom themes, plugins, and content management solutions.',
                    'ar' => 'إنشاء مواقع احترافية باستخدام ووردبريس مع تطوير قوالب وإضافات مخصصة وأنظمة إدارة محتوى مرنة.',
                ],
            ],
            [
                'slug' => 'api-integrations',
                'icon' => 'fas fa-plug',
                'title' => ['en' => 'API Development & Integrations', 'ar' => 'تطوير وربط واجهات البرمجة API'],
                'description' => [
                    'en' => 'Developing secure APIs and integrating third-party services to enable efficient communication between systems.',
                    'ar' => 'بناء واجهات برمجية آمنة وربط الأنظمة المختلفة وخدمات الطرف الثالث بكفاءة عالية.',
                ],
            ],
            [
                'slug' => 'ui-ux',
                'icon' => 'fas fa-palette',
                'title' => ['en' => 'UI/UX & Digital Design', 'ar' => 'تصميم واجهات وتجارب المستخدم'],
                'description' => [
                    'en' => 'Designing user-centered interfaces, branding assets, and digital experiences that strengthen product identity.',
                    'ar' => 'تصميم واجهات رقمية وهوية بصرية وتجارب استخدام تركز على احتياجات المستخدم وتحسين تفاعل العملاء.',
                ],
            ],
            [
                'slug' => 'consulting',
                'icon' => 'fas fa-lightbulb',
                'title' => ['en' => 'Technical Consulting', 'ar' => 'الاستشارات التقنية'],
                'description' => [
                    'en' => 'Helping businesses choose the right technologies, architectures, and strategies to accelerate digital transformation.',
                    'ar' => 'تقديم الاستشارات المتعلقة باختيار التقنيات المناسبة وبناء الحلول الرقمية القابلة للنمو والتوسع.',
                ],
            ],
        ];

        foreach ($services as $index => $data) {
            Service::create([
                'slug' => $data['slug'],
                'icon' => $data['icon'],
                'title' => $data['title'],
                'description' => $data['description'],
                'sort_order' => $index + 1,
                'is_published' => true,
            ]);
        }
    }

    protected function seedSkills(): void
    {
        Skill::query()->delete();

        $technical = [
            ['name' => ['en' => 'PHP, Laravel, ASP.NET, WordPress', 'ar' => 'PHP، Laravel، ASP.NET، WordPress'], 'percent' => 95],
            ['name' => ['en' => 'HTML, CSS, JavaScript, React.js, Bootstrap, jQuery, AJAX', 'ar' => 'HTML، CSS، JavaScript، React.js، Bootstrap، jQuery، AJAX'], 'percent' => 92],
            ['name' => ['en' => 'Flutter', 'ar' => 'Flutter'], 'percent' => 90],
            ['name' => ['en' => 'MySQL, MongoDB, SQL Server', 'ar' => 'MySQL، MongoDB، SQL Server'], 'percent' => 88],
            ['name' => ['en' => 'Docker, Git, Linux, AWS, CI/CD', 'ar' => 'Docker، Git، Linux، AWS، CI/CD'], 'percent' => 85],
            ['name' => ['en' => 'Adobe Photoshop, Illustrator, InDesign, Adobe XD, Branding', 'ar' => 'Photoshop، Illustrator، InDesign، Adobe XD، Branding'], 'percent' => 82],
        ];

        foreach ($technical as $index => $skill) {
            Skill::create([...$skill, 'type' => 'technical', 'sort_order' => $index + 1]);
        }

        $soft = [
            ['en' => 'Problem Solving', 'ar' => 'حل المشكلات'],
            ['en' => 'Team Collaboration', 'ar' => 'العمل الجماعي'],
            ['en' => 'Technical Leadership', 'ar' => 'القيادة التقنية'],
            ['en' => 'Product Thinking', 'ar' => 'التفكير القائم على تطوير المنتجات'],
        ];

        foreach ($soft as $index => $names) {
            Skill::create([
                'type' => 'soft',
                'name' => $names,
                'percent' => 92 - ($index * 2),
                'sort_order' => $index + 1,
            ]);
        }
    }

    protected function seedTechStack(): void
    {
        TechStackItem::query()->delete();

        $items = [
            ['icon_class' => 'fab fa-laravel', 'title' => 'Laravel'],
            ['icon_class' => 'fab fa-php', 'title' => 'PHP'],
            ['icon_class' => 'fab fa-react', 'title' => 'React'],
            ['icon_class' => 'fab fa-wordpress', 'title' => 'WordPress'],
            ['icon_class' => 'fas fa-mobile-alt', 'title' => 'Flutter'],
            ['icon_class' => 'fas fa-database', 'title' => 'MySQL'],
            ['icon_class' => 'fab fa-aws', 'title' => 'AWS'],
            ['icon_class' => 'fab fa-docker', 'title' => 'Docker'],
            ['icon_class' => 'fab fa-git-alt', 'title' => 'Git'],
            ['icon_class' => 'fab fa-bootstrap', 'title' => 'Bootstrap'],
        ];

        foreach ($items as $index => $item) {
            TechStackItem::create([...$item, 'sort_order' => $index + 1]);
        }
    }

    protected function seedCategories(): array
    {
        Category::query()->forceDelete();

        return [
            'web' => Category::create(['slug' => 'web', 'name' => ['en' => 'Web App', 'ar' => 'تطبيق ويب'], 'type' => 'project', 'sort_order' => 1]),
            'mobile' => Category::create(['slug' => 'mobile', 'name' => ['en' => 'Mobile', 'ar' => 'موبايل'], 'type' => 'project', 'sort_order' => 2]),
            'ecommerce' => Category::create(['slug' => 'ecommerce', 'name' => ['en' => 'E-Commerce', 'ar' => 'تجارة إلكترونية'], 'type' => 'project', 'sort_order' => 3]),
            'dev' => Category::create(['slug' => 'dev', 'name' => ['en' => 'Development', 'ar' => 'تطوير'], 'type' => 'blog', 'sort_order' => 4]),
            'seo' => Category::create(['slug' => 'seo', 'name' => ['en' => 'SEO', 'ar' => 'SEO'], 'type' => 'blog', 'sort_order' => 5]),
        ];
    }

    protected function seedProjects(array $categories): void
    {
        Project::query()->forceDelete();
        Tag::query()->delete();

        $projects = array_merge(
            $this->curatedPortfolioProjects(),
            $this->livePortfolioProjects(),
        );

        $created = [];

        foreach ($projects as $index => $data) {
            $created[$data['slug']] = $this->createPortfolioProject($data, $index, $categories);
        }

        $slugs = array_keys($created);
        foreach ($created as $slug => $project) {
            $related = collect($slugs)->reject(fn ($s) => $s === $slug)->take(2);
            foreach ($related->values() as $sort => $relatedSlug) {
                $project->relatedProjects()->attach($created[$relatedSlug]->id, ['sort_order' => $sort + 1]);
            }
        }
    }

    protected function curatedPortfolioProjects(): array
    {
        $path = database_path('seeders/data/curated-portfolio-projects.php');

        return file_exists($path) ? require $path : [];
    }

    protected function livePortfolioProjects(): array
    {
        $curatedSlugs = collect($this->curatedPortfolioProjects())->pluck('slug')->all();
        $skipDomains = [
            'ekhtbari.com',
            'airgate-sa.com',
            'waad-sa.com',
        ];

        $liveProjects = file_exists(database_path('seeders/data/live-portfolio-projects.php'))
            ? require database_path('seeders/data/live-portfolio-projects.php')
            : [];

        $projects = [];
        $imageIndex = 0;

        foreach ($liveProjects as $entry) {
            $domain = $entry['domain'];

            if (in_array($domain, $skipDomains, true)) {
                continue;
            }

            $slug = str($domain)->replace('.', '-')->toString();

            if (in_array($slug, $curatedSlugs, true)) {
                continue;
            }

            $title = $entry['title'];
            $imageIndex++;
            $image = 'project-'.(($imageIndex % 6) + 1).'.jpg';

            $projects[] = [
                'slug' => $slug,
                'title' => ['en' => $title, 'ar' => $title],
                'category' => $this->inferProjectCategory($domain, $title),
                'year' => (string) (2023 + ($imageIndex % 3)),
                'image' => $image,
                'tags' => $this->inferProjectTags($domain, $title),
                'demo_url' => $entry['url'],
            ];
        }

        return $projects;
    }

    protected function inferProjectCategory(string $domain, string $title): string
    {
        $haystack = strtolower($domain.' '.$title);

        if (preg_match('/store|shop|petopia|mkzoon|buraikifa|bashawari|rikaz|gulf|trade|zadfamily|waad|unitedgulf/', $haystack)) {
            return 'ecommerce';
        }

        if (preg_match('/app|mobile|imtiaz|carwash|car-wash/', $haystack)) {
            return 'mobile';
        }

        return 'web';
    }

    protected function inferProjectTags(string $domain, string $title): array
    {
        $haystack = strtolower($domain.' '.$title);

        if (preg_match('/clinic|dent|law|legal|school|property|real/', $haystack)) {
            return ['WordPress', 'PHP', 'UI/UX'];
        }

        if (preg_match('/store|shop|petopia|mkzoon|gulf|trade/', $haystack)) {
            return ['Laravel', 'E-Commerce', 'Payment'];
        }

        if (preg_match('/app|mobile|imtiaz/', $haystack)) {
            return ['Flutter', 'Laravel', 'API'];
        }

        return ['Laravel', 'React', 'MySQL'];
    }

    protected function createPortfolioProject(array $data, int $index, array $categories): Project
    {
        $titleEn = $data['title']['en'] ?? str($data['slug'])->replace('-', ' ')->title()->toString();
        $isCurated = isset($data['overview']);

        $project = Project::create([
            'slug' => $data['slug'],
            'category_id' => $categories[$data['category']]->id,
            'title' => $data['title'] ?? [
                'en' => $titleEn,
                'ar' => $titleEn,
            ],
            'short_description' => $data['short_description'] ?? [
                'en' => "Live website project for {$titleEn}, built with modern web technologies and optimized user experience.",
                'ar' => "موقع إلكتروني فعّال لمشروع {$titleEn}، مبني بتقنيات حديثة وتجربة استخدام محسّنة.",
            ],
            'overview' => $data['overview'] ?? [
                'en' => "Production deployment for {$titleEn} with scalable architecture and business-focused functionality.",
                'ar' => "إطلاق فعلي لمشروع {$titleEn} مع بنية قابلة للتوسع ووظائف موجهة لاحتياجات العمل.",
            ],
            'challenge' => $data['challenge'] ?? [
                'en' => 'Delivering a reliable digital platform aligned with client business goals and performance requirements.',
                'ar' => 'تقديم منصة رقمية موثوقة تتماشى مع أهداف العميل ومتطلبات الأداء.',
            ],
            'solution' => $data['solution'] ?? [
                'en' => 'Implemented a modern stack with responsive design, secure integrations, and maintainable codebase.',
                'ar' => 'تطبيق تقنيات حديثة مع تصميم متجاوب وتكاملات آمنة وقاعدة كود قابلة للصيانة.',
            ],
            'results_summary' => $data['results_summary'] ?? [
                'en' => 'Successfully launched and actively serving users online.',
                'ar' => 'تم الإطلاق بنجاح ويخدم المستخدمين على الإنترنت.',
            ],
            'feature_1' => $data['feature_1'] ?? ['en' => 'Live production website', 'ar' => 'موقع فعّال على الإنترنت'],
            'feature_2' => $data['feature_2'] ?? ['en' => 'Responsive design', 'ar' => 'تصميم متجاوب'],
            'feature_3' => $data['feature_3'] ?? ['en' => 'Secure & scalable', 'ar' => 'آمن وقابل للتوسع'],
            'feature_4' => $data['feature_4'] ?? ['en' => 'Business-ready solution', 'ar' => 'حل جاهز للأعمال'],
            'client' => $data['client'] ?? ['en' => 'Client Project', 'ar' => 'مشروع عميل'],
            'duration' => $data['duration'] ?? ['en' => '2-6 months', 'ar' => '2-6 أشهر'],
            'role' => $data['role'] ?? ['en' => 'Full Stack Developer', 'ar' => 'مطور Full Stack'],
            'industry' => $data['industry'] ?? ['en' => 'Multiple Industries', 'ar' => 'قطاعات متعددة'],
            'year' => $data['year'],
            'demo_url' => $data['demo_url'] ?? null,
            'github_url' => $data['github_url'] ?? null,
            'card_image' => 'assets/images/portfolio/'.$data['image'],
            'featured_image' => 'assets/images/portfolio/'.$data['image'],
            'sort_order' => $index + 1,
            'is_featured' => $data['is_featured'] ?? ($index < 12),
            'is_published' => true,
            'published_at' => now(),
        ]);

        foreach ($data['tags'] as $tagName) {
            $tag = Tag::firstOrCreate(['slug' => str($tagName)->slug()], ['name' => $tagName]);
            $project->tags()->attach($tag);
        }

        $results = $data['results'] ?? [[
            'value' => ['en' => 'Live', 'ar' => 'فعّال'],
            'label' => ['en' => $isCurated && ($data['category'] ?? '') === 'mobile' ? 'App Status' : 'Website Status', 'ar' => $isCurated && ($data['category'] ?? '') === 'mobile' ? 'حالة التطبيق' : 'حالة الموقع'],
        ]];

        foreach ($results as $sort => $result) {
            ProjectResult::create([
                'project_id' => $project->id,
                'value' => $result['value'],
                'label' => $result['label'],
                'sort_order' => $sort + 1,
            ]);
        }

        return $project;
    }

    protected function seedHomepageSections(): void
    {
        $sections = [
            'hero' => [
                'badge' => ['en' => 'Full Stack Developer', 'ar' => 'مطور Full Stack'],
                'title' => ['en' => 'Building Digital Products That Solve Real Problems', 'ar' => 'أصنع حلولاً رقمية تحل مشكلات حقيقية'],
                'subtitle' => ['en' => 'Ahmed Ramadan — scalable web and mobile solutions since 2015.', 'ar' => 'أحمد رمضان — حلول ويب وموبايل قابلة للتوسع منذ 2015.'],
            ],
            'about' => [
                'badge' => ['en' => 'About Me', 'ar' => 'نبذة عني'],
                'title' => ['en' => '10+ Years of Professional Experience', 'ar' => 'أكثر من 10 سنوات من الخبرة المهنية'],
                'subtitle' => ['en' => 'Full Stack Developer specializing in web, mobile, e-commerce, and enterprise solutions.', 'ar' => 'مطور Full Stack متخصص في الويب والموبايل والتجارة الإلكترونية وحلول المؤسسات.'],
            ],
            'services' => [
                'badge' => ['en' => 'Services', 'ar' => 'الخدمات'],
                'title' => ['en' => 'What I Do Best', 'ar' => 'ما أتقنه'],
                'subtitle' => ['en' => 'Web Development, Mobile Apps, E-Commerce, WordPress, APIs & Integrations, UI/UX, and Technical Consulting.', 'ar' => 'تطوير الويب، تطبيقات الموبايل، التجارة الإلكترونية، WordPress، واجهات API، UI/UX، والاستشارات التقنية.'],
            ],
            'skills' => [
                'badge' => ['en' => 'Skills', 'ar' => 'المهارات'],
                'title' => ['en' => 'Technical Expertise', 'ar' => 'الخبرة التقنية'],
                'subtitle' => ['en' => 'Backend, frontend, mobile, databases, DevOps, design, and professional skills.', 'ar' => 'تطوير الخلفية والواجهات والموبايل وقواعد البيانات وDevOps والتصميم والمهارات المهنية.'],
            ],
            'portfolio' => [
                'badge' => ['en' => 'Portfolio', 'ar' => 'معرض الأعمال'],
                'title' => ['en' => 'Featured Projects', 'ar' => 'مشاريع مميزة'],
                'subtitle' => ['en' => 'IK Saudi, Forsan, Speedliy, Elite Homes, Ekhtbari, Btweeq, Bird, Air Gate, and 150+ live client projects.', 'ar' => 'IK Saudi، Forsan، Speedliy، Elite Homes، اختباري، Btweeq، Bird، Air Gate، وأكثر من 150 مشروع عميل فعّال.'],
            ],
            'testimonials' => [
                'badge' => ['en' => 'Testimonials', 'ar' => 'آراء العملاء'],
                'title' => ['en' => 'What Clients Say', 'ar' => 'ماذا يقول العملاء'],
                'subtitle' => ['en' => 'Trusted by startups, enterprises, and freelance clients worldwide.', 'ar' => 'موثوق من قبل الشركات الناشئة والمؤسسات والعملاء المستقلين حول العالم.'],
            ],
            'experience' => [
                'badge' => ['en' => 'Experience', 'ar' => 'الخبرة'],
                'title' => ['en' => 'Professional Journey', 'ar' => 'المسيرة المهنية'],
                'subtitle' => ['en' => 'Over 10 years building web, mobile, and enterprise products — from freelancing in Egypt to Team Lead at OCODA–Bevatel in Saudi Arabia.', 'ar' => 'أكثر من 10 سنوات في بناء منتجات الويب والموبايل والمؤسسات — من العمل الحر في مصر إلى قيادة الفريق في OCODA–Bevatel بالسعودية.'],
            ],
            'pricing' => [
                'badge' => ['en' => 'Pricing', 'ar' => 'الأسعار'],
                'title' => ['en' => 'Flexible Plans', 'ar' => 'خطط مرنة'],
                'subtitle' => ['en' => 'Choose a plan that fits your project scope and timeline.', 'ar' => 'اختر خطة تناسب نطاق مشروعك وجدولك الزمني.'],
            ],
            'blog' => [
                'badge' => ['en' => 'Blog', 'ar' => 'المدونة'],
                'title' => ['en' => 'Latest Insights', 'ar' => 'أحدث المقالات'],
                'subtitle' => ['en' => 'Thoughts on web development, product building, and digital transformation.', 'ar' => 'أفكار حول تطوير الويب وبناء المنتجات والتحول الرقمي.'],
            ],
            'contact' => [
                'badge' => ['en' => 'Contact', 'ar' => 'تواصل'],
                'title' => ['en' => "Let's Build Something Great Together", 'ar' => 'لنبني شيئًا مميزًا معًا'],
                'subtitle' => [
                    'en' => 'I am always excited to collaborate on innovative projects, help businesses solve technical challenges, and transform ideas into successful digital products. If you have a project in mind, let\'s connect and create something meaningful together.',
                    'ar' => 'أسعد دائمًا بالتعاون في المشاريع الجديدة، ومساعدة الشركات على تجاوز التحديات التقنية، وتحويل الأفكار إلى منتجات رقمية ناجحة. إذا كانت لديك فكرة أو مشروع، فلنتواصل ونصنع شيئًا مميزًا معًا.',
                ],
            ],
            'cta' => [
                'badge' => ['en' => 'Get Started', 'ar' => 'ابدأ الآن'],
                'title' => ['en' => "Let's Talk", 'ar' => 'لنتحدث'],
                'subtitle' => ['en' => 'Ready to turn your idea into a reliable digital product?', 'ar' => 'هل أنت مستعد لتحويل فكرتك إلى منتج رقمي موثوق؟'],
                'settings' => [
                    'button_label' => ['en' => 'Get in Touch', 'ar' => 'تواصل معي'],
                ],
            ],
        ];

        $sortOrder = 1;
        foreach ($sections as $key => $data) {
            $settings = $data['settings'] ?? [];

            HomepageSection::updateOrCreate(['key' => $key], [
                'badge' => $data['badge'],
                'title' => $data['title'],
                'subtitle' => $data['subtitle'],
                'is_enabled' => $key !== 'pricing',
                'sort_order' => $sortOrder++,
                'settings' => $settings,
            ]);
        }
    }

    protected function seedTestimonials(): void
    {
        Testimonial::query()->forceDelete();

        $testimonials = [
            [
                'quote' => [
                    'en' => 'Ahmed delivered a scalable platform that exceeded our expectations. His technical expertise and attention to detail made all the difference.',
                    'ar' => 'قدم أحمد منصة قابلة للتوسع تجاوزت توقعاتنا. خبرته التقنية واهتمامه بالتفاصيل أحدثا فرقًا كبيرًا.',
                ],
                'author_name' => 'Client Partner',
                'author_role' => ['en' => 'Startup Founder', 'ar' => 'مؤسس شركة ناشئة'],
            ],
            [
                'quote' => [
                    'en' => 'Professional, reliable, and highly skilled. Ahmed transformed our business requirements into a polished digital product.',
                    'ar' => 'محترف وموثوق وذو مهارة عالية. حوّل أحمد متطلبات أعمالنا إلى منتج رقمي متقن.',
                ],
                'author_name' => 'Enterprise Client',
                'author_role' => ['en' => 'Product Manager', 'ar' => 'مدير منتج'],
            ],
            [
                'quote' => [
                    'en' => 'Working with Ahmed on our e-commerce project was seamless. He understood our goals and delivered on time with excellent quality.',
                    'ar' => 'التعاون مع أحمد في مشروع التجارة الإلكترونية كان سلسًا. فهم أهدافنا وسلّم في الوقت المحدد بجودة ممتازة.',
                ],
                'author_name' => 'E-Commerce Client',
                'author_role' => ['en' => 'Business Owner', 'ar' => 'صاحب عمل'],
            ],
        ];

        foreach ($testimonials as $index => $data) {
            Testimonial::create([
                ...$data,
                'author_image' => 'assets/images/testimonials/client-'.($index + 1).'.jpg',
                'rating' => 5,
                'sort_order' => $index + 1,
                'is_published' => true,
            ]);
        }
    }

    protected function seedExperience(): void
    {
        ExperienceItem::query()->delete();

        $items = [
            [
                'date_display' => 'Dec 2022 – Present',
                'title' => ['en' => 'Senior Full Stack Developer → Team Lead', 'ar' => 'مطور Full Stack أول ← قائد فريق'],
                'organization' => 'OCODA – Bevatel (Saudi Arabia)',
                'description' => [
                    'en' => 'Develop, maintain, and optimize full-stack web applications using modern technologies. Collaborate with designers, product managers, and stakeholders to translate business requirements into technical solutions. Design scalable, secure, high-performance front-end and back-end architectures and RESTful APIs. Promoted to Team Lead after one year; lead a development team, conduct code reviews, mentor engineers, guide system design, coordinate sprint delivery, and resolve technical risks to ensure on-time, high-quality releases.',
                    'ar' => 'تطوير وصيانة وتحسين تطبيقات الويب full-stack بتقنيات حديثة. التعاون مع المصممين ومديري المنتجات لتحويل متطلبات العمل إلى حلول تقنية. تصميم بنى front-end وback-end قابلة للتوسع وآمنة وعالية الأداء مع RESTful APIs. ترقية إلى قائد فريق بعد سنة؛ قيادة فريق المطورين، مراجعات الكود، إرشاد الفريق، توجيه قرارات التصميم، تنسيق السبرنتات، وحل المخاطر التقنية لضمان تسليم عالي الجودة.',
                ],
            ],
            [
                'date_display' => 'Jan 2015 – Present',
                'title' => ['en' => 'Senior Full Stack Developer & Graphic Designer', 'ar' => 'مطور Full Stack أول ومصمم جرافيك'],
                'organization' => 'Freelancing',
                'description' => [
                    'en' => 'Develop and maintain full-stack web applications for clients worldwide. Collaborate with cross-functional teams to deliver high-quality software. Design scalable, responsive user interfaces, visual identity, branding guidelines, and engaging UI/UX. Create and edit multimedia content including images, logos, and brand assets alongside development work.',
                    'ar' => 'تطوير وصيانة تطبيقات full-stack لعملاء حول العالم. التعاون مع فرق متعددة التخصصات لتسليم برمجيات عالية الجودة. تصميم واجهات متجاوبة وهوية بصرية وإرشادات العلامة التجارية وتجارب UI/UX. إنتاج وتحرير محتوى multimedia بما في ذلك الصور والشعارات إلى جانب التطوير.',
                ],
            ],
            [
                'date_display' => 'Jun 2021 – Dec 2022',
                'title' => ['en' => 'Senior Full Stack Developer', 'ar' => 'مطور Full Stack أول'],
                'organization' => 'Dimofinf (Saudi Arabia)',
                'description' => [
                    'en' => 'Developed and maintained full-stack web applications. Collaborated with designers, product managers, and developers to deliver high-quality solutions. Designed scalable, responsive user interfaces and RESTful APIs connecting front-end and back-end systems.',
                    'ar' => 'تطوير وصيانة تطبيقات full-stack. التعاون مع المصممين ومديري المنتجات والمطورين لتسليم حلول عالية الجودة. تصميم واجهات متجاوبة قابلة للتوسع وRESTful APIs تربط الواجهة الأمامية والخلفية.',
                ],
            ],
            [
                'date_display' => 'May 2019 – Jun 2021',
                'title' => ['en' => 'Senior Full Stack Developer', 'ar' => 'مطور Full Stack أول'],
                'organization' => 'Quantum SIT (Egypt)',
                'description' => [
                    'en' => 'Developed and maintained full-stack web applications. Worked with cross-functional teams to deliver high-quality software. Built scalable, responsive user interfaces and RESTful APIs for seamless front-end and back-end communication.',
                    'ar' => 'تطوير وصيانة تطبيقات full-stack. العمل مع فرق متعددة التخصصات لتسليم برمجيات عالية الجودة. بناء واجهات متجاوبة قابلة للتوسع وRESTful APIs للتواصل السلس بين الواجهة والخلفية.',
                ],
            ],
            [
                'date_display' => 'Sep 2018 – Feb 2019',
                'title' => ['en' => 'Senior Backend Developer', 'ar' => 'مطور Backend أول'],
                'organization' => 'El Watan News (Egypt)',
                'description' => [
                    'en' => 'Developed and maintained the El Watan News flagship platform — a high-traffic media product. Built responsive, high-performance interfaces and RESTful APIs. Led modernization from legacy stacks to modern technologies, refactored systems for scalability, and contributed to architectural decisions for a high-availability news platform.',
                    'ar' => 'تطوير وصيانة منصة El Watan News الرئيسية — منتج إعلامي عالي الزيارات. بناء واجهات عالية الأداء وRESTful APIs. قيادة تحديث التقنيات القديمة إلى stacks حديثة، وإعادة هيكلة الأنظمة للتوسع، والمساهمة في قرارات البنية لمنصة إعلامية عالية التوفر.',
                ],
            ],
            [
                'date_display' => 'Jan 2017 – Jul 2018',
                'title' => ['en' => 'Senior Backend Developer', 'ar' => 'مطور Backend أول'],
                'organization' => 'Be In Track (Egypt)',
                'description' => [
                    'en' => 'Developed and maintained full-stack web applications. Collaborated with designers, product managers, and developers to deliver high-quality software. Designed scalable, responsive user interfaces and RESTful APIs between front-end and back-end systems.',
                    'ar' => 'تطوير وصيانة تطبيقات full-stack. التعاون مع المصممين ومديري المنتجات والمطورين لتسليم برمجيات عالية الجودة. تصميم واجهات متجاوبة قابلة للتوسع وRESTful APIs بين الواجهة الأمامية والخلفية.',
                ],
            ],
        ];

        foreach ($items as $index => $item) {
            ExperienceItem::create([
                'type' => 'work',
                ...$item,
                'sort_order' => $index + 1,
            ]);
        }
    }

    protected function seedPricing(): void
    {
        PricingFeature::query()->delete();
        PricingPlan::query()->forceDelete();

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
            ['slug' => 'ui-design-trends', 'prefix' => 'blog2', 'category' => 'dev', 'image' => 'blog-2.jpg', 'date' => '2026-04-28', 'read' => 6],
            ['slug' => 'seo-strategies-freelancers', 'prefix' => 'blog3', 'category' => 'seo', 'image' => 'blog-3.jpg', 'date' => '2026-04-10', 'read' => 7],
        ];

        foreach ($posts as $index => $data) {
            $prefix = $data['prefix'];
            Post::create([
                'slug' => $data['slug'],
                'category_id' => $categories[$data['category']]->id,
                'author_name' => 'Ahmed Ramadan',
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
        }
    }
}
