<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ArticleController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Articles/Index', [
            'articles' => Article::with('category')
                ->orderByDesc('is_featured')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->paginate(6)
                ->withQueryString(),
            'categories' => ArticleCategory::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Articles/Form', [
            'article' => null,
            'categories' => ArticleCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $slug = Str::slug($request->input('slug') ?: $request->input('title'));
        $request->merge(['slug' => $slug]);

        $data = $this->validateArticle($request);

        if (! empty($data['is_featured'])) {
            Article::query()->where('is_featured', true)->update(['is_featured' => false]);
        }

        if (empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')->with('success', 'Đã đăng bài viết mới.');
    }

    public function edit(Article $article): Response
    {
        return Inertia::render('Admin/Articles/Form', [
            'article' => $article,
            'categories' => ArticleCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $slug = Str::slug($request->input('slug') ?: $request->input('title'));
        $request->merge(['slug' => $slug]);

        $data = $this->validateArticle($request, $article->id);

        if (! empty($data['is_featured'])) {
            Article::query()->where('id', '!=', $article->id)->where('is_featured', true)->update(['is_featured' => false]);
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')->with('success', 'Đã cập nhật bài viết.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Đã xóa bài viết.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $slug = Str::slug($request->input('slug') ?: $request->input('name'));
        $request->merge(['slug' => $slug]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:128'],
            'slug' => ['required', 'string', 'max:128', 'unique:article_categories,slug'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        ArticleCategory::create($data);

        return back()->with('success', 'Đã thêm chuyên mục bài viết.');
    }

    public function updateCategory(Request $request, ArticleCategory $category): RedirectResponse
    {
        $slug = Str::slug($request->input('slug') ?: $request->input('name'));
        $request->merge(['slug' => $slug]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:128'],
            'slug' => ['required', 'string', 'max:128', Rule::unique('article_categories', 'slug')->ignore($category->id)],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        $category->update($data);

        return back()->with('success', 'Đã cập nhật chuyên mục.');
    }

    public function destroyCategory(ArticleCategory $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'Đã xóa chuyên mục.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateArticle(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'category_id' => ['nullable', 'exists:article_categories,id'],
            'slug' => ['required', 'string', 'max:191', Rule::unique('articles', 'slug')->ignore($ignoreId)],
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['required', 'string'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'string', 'max:500'],
            'read_time' => ['nullable', 'string', 'max:64'],
            'published_label' => ['nullable', 'string', 'max:64'],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
            'sort_order' => ['integer'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}

