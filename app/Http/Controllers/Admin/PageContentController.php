<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoreValue;
use App\Models\HomeMetric;
use App\Models\PageContent;
use App\Models\Partner;
use App\Models\TeamMember;
use App\Models\TickerKeyword;
use App\Services\SiteContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PageContentController extends Controller
{
    public function index(Request $request): Response
    {
        $pages = PageContent::query()->orderBy('id')->get();
        $activeKey = $request->query('page', $pages->first()?->page_key ?? 'home');

        return Inertia::render('Admin/Pages/Index', [
            'pages' => $pages,
            'activeKey' => $activeKey,
            'metrics' => HomeMetric::query()->orderBy('sort_order')->orderBy('id')->get(),
            'keywords' => TickerKeyword::query()->orderBy('sort_order')->orderBy('id')->get(),
            'coreValues' => CoreValue::query()->orderBy('sort_order')->orderBy('id')->get(),
            'teamMembers' => TeamMember::query()->orderBy('sort_order')->orderBy('id')->get(),
            'partners' => Partner::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, string $pageKey, SiteContentService $siteContent): RedirectResponse
    {
        $page = PageContent::query()->where('page_key', $pageKey)->firstOrFail();

        $data = $request->validate([
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:1000'],
            'hero_lines' => ['nullable', 'array'],
            'hero_lines.*' => ['nullable', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string', 'max:2000'],
            'hero_image' => ['nullable', 'string', 'max:500'],
            'hero_image_alt' => ['nullable', 'string', 'max:255'],
            'sections' => ['nullable', 'array'],
        ]);

        $page->update([
            'seo_title' => $data['seo_title'] ?? null,
            'seo_description' => $data['seo_description'] ?? null,
            'hero_lines' => array_values(array_filter($data['hero_lines'] ?? [], fn ($line) => $line !== null && $line !== '')),
            'hero_description' => $data['hero_description'] ?? null,
            'hero_image' => $data['hero_image'] ?? null,
            'hero_image_alt' => $data['hero_image_alt'] ?? null,
            'sections' => $data['sections'] ?? [],
            'updated_by' => $request->user()?->id,
        ]);

        $siteContent->clearCache($pageKey);

        return back()->with('success', "Đã cập nhật nội dung trang {$page->page_name}.");
    }
}
