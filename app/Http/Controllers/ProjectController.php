<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Repositories\HomeRepository;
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
    ) {}

    public function index()
    {
        $locale = app()->getLocale();
        $categorySlug = request('category');
        $year = request('year');

        $cacheKey = 'projects.index.'.$locale.'.'.md5(json_encode([$categorySlug, $year, request('page', 1)]));

        $totalProjects = Cache::remember('projects.total', 3600, fn () => Project::query()
            ->where('is_published', true)
            ->count());

        $projects = Cache::remember($cacheKey, 3600, function () use ($categorySlug, $year) {
            return Project::query()
                ->select([
                    'id',
                    'slug',
                    'category_id',
                    'title',
                    'short_description',
                    'year',
                    'demo_url',
                    'github_url',
                    'card_image',
                    'sort_order',
                    'is_featured',
                    'published_at',
                ])
                ->with([
                    'category:id,slug,name',
                    'tags:id,name',
                ])
                ->where('is_published', true)
                ->when($categorySlug, fn ($query) => $query->whereHas(
                    'category',
                    fn ($categoryQuery) => $categoryQuery->where('slug', $categorySlug)
                ))
                ->when($year, fn ($query) => $query->where('year', $year))
                ->orderByDesc('is_featured')
                ->orderByDesc('published_at')
                ->orderBy('sort_order')
                ->paginate(9)
                ->withQueryString();
        });

        $categories = Cache::remember('projects.categories.'.$locale, 3600, fn () => Category::query()
            ->whereHas('projects', fn ($query) => $query->where('is_published', true))
            ->orderBy('sort_order')
            ->get());

        $years = Cache::remember('projects.years', 3600, fn () => Project::query()
            ->where('is_published', true)
            ->whereNotNull('year')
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
            'categories' => $categories,
            'years' => $years,
            'totalProjects' => $totalProjects,
            'activeCategory' => $categorySlug,
            'activeYear' => $year,
            'seo' => $seo,
            'activeNav' => 'portfolio',
        ]));
    }

    public function show(Project $project)
    {
        abort_unless($project->is_published, 404);

        $project = Cache::remember(
            "project.{$project->slug}.".app()->getLocale(),
            3600,
            fn () => Project::query()
                ->with(['category', 'tags', 'results', 'relatedProjects.category', 'seo'])
                ->whereKey($project->getKey())
                ->firstOrFail()
        );

        $locale = app()->getLocale();
        $seo = $this->seo->forModel($project, [
            'title' => $project->getTranslation('title', $locale).' | '.$this->profile->name($locale),
            'description' => $project->getTranslation('short_description', $locale),
            'og_image' => media_url($project, 'featured', $project->featured_image, 'webp') ?? asset($project->featured_image),
            'canonical' => localized_url(route('projects.show', $project, false)),
            'robots' => 'index, follow',
        ]);

        return view('pages.projects.show', $this->siteContext([
            'project' => $project,
            'seo' => $seo,
            'structuredData' => $this->structuredData->forProject($project),
            'activeNav' => 'portfolio',
        ]));
    }
}
