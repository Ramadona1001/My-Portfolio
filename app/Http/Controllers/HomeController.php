<?php

namespace App\Http\Controllers;

use App\Models\HomepageSection;
use App\Repositories\HomeRepository;
use App\Services\ProfileService;
use App\Services\SeoService;
use App\Services\SettingService;
use App\Services\StructuredDataService;

class HomeController extends Controller
{
    use SharesSiteContext;

    public function __construct(
        protected HomeRepository $home,
        protected SettingService $settings,
        protected SeoService $seo,
        protected StructuredDataService $structuredData,
        protected ProfileService $profileService,
    ) {}

    public function index()
    {
        $payload = [
            'profile' => $this->home->profile(),
            'profileHighlights' => $this->home->profileHighlights(),
            'heroStats' => $this->home->heroStats(),
            'heroTypingPhrases' => $this->home->heroTypingPhrases(),
            'heroSocialLinks' => $this->home->socialLinks('hero'),
            'contactSocialLinks' => $this->home->socialLinks('contact'),
            'footerSocialLinks' => $this->home->socialLinks('footer'),
            'statistics' => $this->home->statistics(),
            'services' => $this->home->services(),
            'skills' => $this->home->skills(),
            'techStack' => $this->home->techStack(),
            'projects' => $this->home->projects(),
            'testimonials' => $this->home->testimonials(),
            'experience' => $this->home->experience(),
            'pricingPlans' => $this->home->pricingPlans(),
            'posts' => $this->home->posts(),
            'settings' => $this->settings->all(),
            'sections' => HomepageSection::cachedOrdered(),
        ];

        $seo = $this->seo->forModel(null, array_merge(
            app(\App\Services\SiteConfigurationService::class)->defaultSeo(),
            ['canonical' => localized_url('/')],
        ));

        return view('pages.home', $this->siteContext(array_merge($payload, [
            'seo' => $seo,
            'structuredData' => $this->structuredData->forHomepage(),
        ])));
    }
}
