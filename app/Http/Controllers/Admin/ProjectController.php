<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Projects/Index', [
            'projects' => Project::with('categories')->orderBy('sort_order')->orderByDesc('id')->paginate(6)->withQueryString(),
            'categories' => ProjectCategory::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Projects/Form', [
            'project' => null,
            'categories' => ProjectCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $slug = Str::slug($request->input('slug') ?: $request->input('client') . '-' . $request->input('title'));
        $request->merge(['slug' => $slug]);

        $data = $this->validateProject($request);
        $categoryIds = $data['category_ids'] ?? [];
        unset($data['category_ids']);

        $project = Project::create($data);
        $project->categories()->sync($categoryIds);

        return redirect()->route('admin.projects.index')->with('success', 'Đã thêm dự án mới.');
    }

    public function edit(Project $project): Response
    {
        $project->load('categories');

        return Inertia::render('Admin/Projects/Form', [
            'project' => $project,
            'categories' => ProjectCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $slug = Str::slug($request->input('slug') ?: $request->input('title'));
        $request->merge(['slug' => $slug]);

        $data = $this->validateProject($request, $project->id);
        $categoryIds = $data['category_ids'] ?? [];
        unset($data['category_ids']);

        $project->update($data);
        $project->categories()->sync($categoryIds);

        return redirect()->route('admin.projects.index')->with('success', 'Đã cập nhật hồ sơ dự án.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Đã xóa dự án.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $slug = Str::slug($request->input('slug') ?: $request->input('name'));
        $request->merge(['slug' => $slug]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:128'],
            'slug' => ['required', 'string', 'max:128', 'unique:project_categories,slug'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        ProjectCategory::create($data);

        return back()->with('success', 'Đã thêm danh mục dự án.');
    }

    public function updateCategory(Request $request, ProjectCategory $category): RedirectResponse
    {
        $slug = Str::slug($request->input('slug') ?: $request->input('name'));
        $request->merge(['slug' => $slug]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:128'],
            'slug' => ['required', 'string', 'max:128', Rule::unique('project_categories', 'slug')->ignore($category->id)],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        $category->update($data);

        return back()->with('success', 'Đã cập nhật danh mục dự án.');
    }

    public function destroyCategory(ProjectCategory $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'Đã xóa danh mục dự án.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProject(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'slug' => ['required', 'string', 'max:191', Rule::unique('projects', 'slug')->ignore($ignoreId)],
            'client' => ['required', 'string', 'max:191'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string'],
            'image' => ['nullable', 'string', 'max:500'],
            'background' => ['required', 'string'],
            'challenge' => ['required', 'string'],
            'solution' => ['required', 'string'],
            'kpis' => ['nullable', 'array'],
            'kpis.*.value' => ['required_with:kpis', 'string', 'max:64'],
            'kpis.*.label' => ['required_with:kpis', 'string', 'max:255'],
            'is_featured' => ['boolean'],
            'featured_order' => ['integer'],
            'is_published' => ['boolean'],
            'sort_order' => ['integer'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:1000'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:project_categories,id'],
        ]);
    }
}

