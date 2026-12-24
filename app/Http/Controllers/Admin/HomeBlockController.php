<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeMetric;
use App\Models\TickerKeyword;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeBlockController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/HomeBlocks/Index', [
            'metrics' => HomeMetric::query()->orderBy('sort_order')->orderBy('id')->get(),
            'keywords' => TickerKeyword::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function storeMetric(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'target_value' => ['required', 'string', 'max:32'],
            'prefix' => ['nullable', 'string', 'max:16'],
            'suffix' => ['nullable', 'string', 'max:16'],
            'label' => ['required', 'string', 'max:255'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        HomeMetric::create($data);

        return back()->with('success', 'Đã thêm chỉ số hiệu suất.');
    }

    public function updateMetric(Request $request, HomeMetric $metric): RedirectResponse
    {
        $data = $request->validate([
            'target_value' => ['required', 'string', 'max:32'],
            'prefix' => ['nullable', 'string', 'max:16'],
            'suffix' => ['nullable', 'string', 'max:16'],
            'label' => ['required', 'string', 'max:255'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        $metric->update($data);

        return back()->with('success', 'Đã cập nhật chỉ số hiệu suất.');
    }

    public function destroyMetric(HomeMetric $metric): RedirectResponse
    {
        $metric->delete();

        return back()->with('success', 'Đã xóa chỉ số hiệu suất.');
    }

    public function storeKeyword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'word' => ['required', 'string', 'max:128'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        TickerKeyword::create($data);

        return back()->with('success', 'Đã thêm từ khóa chạy chữ.');
    }

    public function updateKeyword(Request $request, TickerKeyword $keyword): RedirectResponse
    {
        $data = $request->validate([
            'word' => ['required', 'string', 'max:128'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        $keyword->update($data);

        return back()->with('success', 'Đã cập nhật từ khóa.');
    }

    public function destroyKeyword(TickerKeyword $keyword): RedirectResponse
    {
        $keyword->delete();

        return back()->with('success', 'Đã xóa từ khóa.');
    }
}

