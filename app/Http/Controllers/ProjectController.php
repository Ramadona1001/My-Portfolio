<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;
use App\Models\Service;
use App\Services\PortfolioLegacySyncService;
use App\Services\ProfileService;
use App\Services\SeoService;
use App\Services\StructuredDataService;
use Illuminate\Support\Facades\Cache;

class ProjectController extends Controller
{
    use SharesSiteContext;

    public function __construct(
        protected SeoService $seo,
        protected StructuredDataService $structuredData,
        protected ProfileService $profile,
        protected PortfolioLegacySyncService $portfolioSync,
    ) {}

    public function index()
    {
        $this->portfolioSync->syncIfEmpty();
        $locale = app()->getLocale();
        $serviceSlug = request('service', request('category'));
        $year = request('year');

        $cacheKey = 'portfolio.index.'.$locale.'.'.md5(json_encode([$serviceSlug, $year, request('page', 1)]));

        $totalProjects = Cache::remember('portfolio.total', 3600, fn () => PortfolioProject::query()
            ->published()
            ->count());

        $projects = Cache::remember($cacheKey, 3600, function () use ($serviceSlug, $year) {
            return PortfolioProject::query()
                ->select([
                    'id',
                    'slug',
                    'title',
                    'summary',
                    'cover_image',
                    'project_url',
                    'completed_on',
                    'display_order',
                    'is_featured',
                ])
                ->with(['services:id,slug,title'])
                ->published()
                ->when($serviceSlug, fn ($query) => $query->whereHas(
                    'services',
                    fn ($serviceQuery) => $serviceQuery->where('slug', $serviceSlug)
                ))
                ->when($year, fn ($query) => $query->whereYear('completed_on', $year))
                ->orderByDesc('is_featured')
                ->orderBy('display_order')
                ->orderByDesc('completed_on')
                ->paginate(9)
                ->withQueryString();
        });

        $services = Cache::remember('portfolio.services.'.$locale, 3600, fn () => Service::query()
            ->whereHas('portfolioProjects', fn ($query) => $query->published())
            ->orderBy('sort_order')
            ->get());

        $years = Cache::remember('portfolio.years', 3600, fn () => PortfolioProject::query()
            ->published()
            ->whereNotNull('completed_on')
            ->selectRaw('YEAR(completed_on) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year'));

        $seo = $this->seo->forModel(null, [
            'title' => __('portfolio.portfolio.indexTitle').' | '.$this->profile->name(),
            'description' => __('portfolio.portfolio.indexSubtitle'),
            'canonical' => localized_url(route('projects.index', [], false)),
        ]);

        return view('pages.projects.index', $this->siteContext([
            'projects' => $projects,
            'services' => $services,
            'categories' => $services,
            'years' => $years,
            'totalProjects' => $totalProjects,
            'activeCategory' => $serviceSlug,
            'activeYear' => $year,
            'seo' => $seo,
            'activeNav' => 'portfolio',
        ]));
    }

    public function show(PortfolioProject $project)
    {
        abort_unless($project->is_published, 404);

        $locale = app()->getLocale();

        $project = Cache::remember(
            "portfolio.{$project->slug}.{$locale}",
            3600,
            fn () => PortfolioProject::query()
                ->with(['services', 'images'])
                ->whereKey($project->getKey())
                ->firstOrFail()
        );

        $related = Cache::remember(
            "portfolio.{$project->slug}.related",
            3600,
            fn () => PortfolioProject::query()
                ->published()
                ->whereKeyNot($project->getKey())
                ->when(
                    $project->services->isNotEmpty(),
                    fn ($query) => $query->whereHas(
                        'services',
                        fn ($q) => $q->whereIn('services.id', $project->services->pluck('id'))
                    )
                )
                ->orderByDesc('is_featured')
                ->orderBy('display_order')
                ->limit(2)
                ->get()
        );

        $seo = $this->seo->forModel(null, [
            'title' => $project->getTranslation('meta_title', $locale, false)
                ?: $project->getTranslation('title', $locale).' | '.$this->profile->name($locale),
            'description' => $project->getTranslation('meta_description', $locale, false)
                ?: $project->getTranslation('summary', $locale),
            'keywords' => $project->getTranslation('keywords', $locale, false) ?: '',
            'og_image' => portfolio_asset_url($project->og_image) ?? portfolio_asset_url($project->cover_image),
            'canonical' => $project->canonical_url ?: localized_url(route('projects.show', $project, false)),
            'robots' => $project->robots ?: 'index, follow',
        ]);

        return view('pages.projects.show', $this->siteContext([
            'project' => $project,
            'relatedProjects' => $related,
            'seo' => $seo,
            'structuredData' => $this->structuredData->forPortfolioProject($project),
            'activeNav' => 'portfolio',
        ]));
    }
}