<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function projects(): View
    {
        return view('pages.projects');
    }

    public function projectDetail(Request $request, ?string $slug = null): View
    {
        return view('pages.project-detail', [
            'projectSlug' => $slug ?: $request->query('id', 'solara-skincare'),
        ]);
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function news(): View
    {
        return view('pages.news');
    }

    public function articleDetail(Request $request, ?string $slug = null): View
    {
        return view('pages.article-detail', [
            'articleSlug' => $slug ?: $request->query('id', 'attention-economics-2026'),
        ]);
    }

    public function careers(): View
    {
        return view('pages.careers');
    }
}

