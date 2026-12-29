<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\CareerBenefit;
use App\Models\CoreValue;
use App\Models\Department;
use App\Models\HomeMetric;
use App\Models\JobPosting;
use App\Models\Partner;
use App\Models\ProcessStep;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Services\SiteContentService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(private readonly SiteContentService $siteContent)
    {
    }

    public function home(): View
    {
        $page = $this->siteContent->page('home');
        $metrics = HomeMetric::activeOrdered()->get();

        $featuredProjects = Project::publishedOrdered()
            ->with('categories')
            ->where('is_featured', true)
            ->orderBy('featured_order')
            ->get();

        if ($featuredProjects->isEmpty()) {
            $featuredProjects = Project::publishedOrdered()->with('categories')->take(4)->get();
        }

        $services = Service::activeOrdered()
            ->where('show_on_home', true)
            ->get();

        $partners = Partner::activeOrdered()->get();

        $latestArticles = Article::publishedOrdered()
            ->with('category')
            ->take(3)
            ->get();

        return view('pages.home', compact(
            'page',
            'metrics',
            'featuredProjects',
            'services',
            'partners',
            'latestArticles'
        ));
    }

    public function about(): View
    {
        $page = $this->siteContent->page('about');
        $coreValues = CoreValue::activeOrdered()->get();
        $teamMembers = TeamMember::activeOrdered()->get();
        $partners = Partner::activeOrdered()->get();

        return view('pages.about', compact(
            'page',
            'coreValues',
            'teamMembers',
            'partners'
        ));
    }

    public function projects(): View
    {
        $page = $this->siteContent->page('projects');
        $projects = Project::publishedOrdered()->with('categories')->get();

        return view('pages.projects', compact('page', 'projects'));
    }

    public function projectDetail(Request $request, ?string $slug = null): View
    {
        $page = $this->siteContent->page('projects');
        $targetSlug = $slug ?: $request->query('id');

        $project = Project::query()
            ->where('is_published', true)
            ->when($targetSlug, fn ($q) => $q->where('slug', $targetSlug))
            ->firstOrFail();

        $relatedProjects = Project::publishedOrdered()
            ->where('id', '!=', $project->id)
            ->get();

        return view('pages.project-detail', compact('page', 'project', 'relatedProjects'));
    }

    public function services(): View
    {
        $page = $this->siteContent->page('services');
        $services = Service::activeOrdered()->get();
        $processSteps = ProcessStep::activeOrdered()->get();

        return view('pages.services', compact('page', 'services', 'processSteps'));
    }

    public function news(): View
    {
        $page = $this->siteContent->page('news');
        $categories = ArticleCategory::activeOrdered()->get();
        $allArticles = Article::publishedOrdered()->with('category')->get();

        $featuredArticle = $allArticles->firstWhere('is_featured', true) ?? $allArticles->first();

        $articlesPayload = $allArticles->map(fn (Article $article): array => [
            'id' => $article->slug,
            'category' => $article->category?->name ?? '',
            'date' => $article->display_date,
            'featured' => (bool) ($featuredArticle && $article->id === $featuredArticle->id),
            'title' => $article->title,
            'excerpt' => $article->excerpt,
            'image' => SiteContentService::resolveImageUrl($article->image),
            'url' => route('news.show', $article->slug),
        ])->values();

        return view('pages.news', compact(
            'page',
            'categories',
            'featuredArticle',
            'articlesPayload'
        ));
    }

    public function articleDetail(Request $request, ?string $slug = null): View
    {
        $page = $this->siteContent->page('news');
        $targetSlug = $slug ?: $request->query('id');

        $article = Article::query()
            ->where('is_published', true)
            ->when($targetSlug, fn ($q) => $q->where('slug', $targetSlug))
            ->firstOrFail();

        $relatedArticles = Article::publishedOrdered()
            ->where('id', '!=', $article->id)
            ->get();

        return view('pages.article-detail', compact('page', 'article', 'relatedArticles'));
    }

    public function careers(): View
    {
        $page = $this->siteContent->page('careers');
        $benefits = CareerBenefit::activeOrdered()->get();
        $departments = Department::activeOrdered()->get();
        $jobs = JobPosting::activeOrdered()->with('department')->get();

        return view('pages.careers', compact(
            'page',
            'benefits',
            'departments',
            'jobs'
        ));
    }
}
