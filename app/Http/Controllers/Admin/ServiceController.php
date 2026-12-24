<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProcessStep;
use App\Models\Service;
use App\Services\SiteContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ServiceController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Services/Index', [
            'services' => Service::query()->orderBy('sort_order')->orderBy('id')->get(),
            'processSteps' => ProcessStep::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function storeService(Request $request, SiteContentService $siteContent): RedirectResponse
    {
        $data = $request->validate([
            'number_label' => ['required', 'string', 'max:16'],
            'title' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'string', 'max:500'],
            'show_on_home' => ['boolean'],
            'show_in_consult_modal' => ['boolean'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        $data['slug'] = $this->uniqueSlug($request->input('slug') ?: $data['title']);

        Service::create($data);
        $siteContent->clearCache();

        return back()->with('success', 'Đã thêm dịch vụ mới.');
    }

    public function updateService(Request $request, Service $service, SiteContentService $siteContent): RedirectResponse
    {
        $data = $request->validate([
            'number_label' => ['required', 'string', 'max:16'],
            'title' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'string', 'max:500'],
            'show_on_home' => ['boolean'],
            'show_in_consult_modal' => ['boolean'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        $data['slug'] = $this->uniqueSlug($request->input('slug') ?: $data['title'], $service->id);

        $service->update($data);
        $siteContent->clearCache();

        return back()->with('success', 'Đã cập nhật dịch vụ.');
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'dich-vu';
        $slug = $base;
        $counter = 2;

        while (
            Service::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    public function destroyService(Service $service, SiteContentService $siteContent): RedirectResponse
    {
        $service->delete();
        $siteContent->clearCache();

        return back()->with('success', 'Đã xóa dịch vụ.');
    }

    public function storeStep(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'step_number' => ['required', 'string', 'max:16'],
            'title' => ['required', 'string', 'max:191'],
            'description' => ['required', 'string'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        ProcessStep::create($data);

        return back()->with('success', 'Đã thêm bước quy trình.');
    }

    public function updateStep(Request $request, ProcessStep $step): RedirectResponse
    {
        $data = $request->validate([
            'step_number' => ['required', 'string', 'max:16'],
            'title' => ['required', 'string', 'max:191'],
            'description' => ['required', 'string'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        $step->update($data);

        return back()->with('success', 'Đã cập nhật bước quy trình.');
    }

    public function destroyStep(ProcessStep $step): RedirectResponse
    {
        $step->delete();

        return back()->with('success', 'Đã xóa bước quy trình.');
    }
}

