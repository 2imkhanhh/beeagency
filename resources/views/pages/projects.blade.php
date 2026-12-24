@php
  use App\Services\SiteContentService;
@endphp
@extends('layouts.app')

@section('title', $page?->seo_title ?: 'Dự án tiêu biểu — Bee Agency')
@section('meta_description', $page?->seo_description ?: 'Khám phá các chiến dịch Branding, Performance Marketing, Social & Content và Creative Production thực chiến bởi Bee Agency.')
@section('body_class', 'page-projects')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/projects.css') }}">
@endpush

@section('content')
  <!-- Page Hero (Asymmetric Editorial Split) -->
  <section class="page-hero page-hero--glow projects-hero">
    <div class="editorial-container">
      <div class="projects-hero-grid">
        <div class="projects-hero-content">
          <h1 class="page-hero-title split-reveal" data-hero-reveal>
            @include('partials.hero-lines', ['lines' => $page?->hero_lines ?? [], 'accentClass' => 'projects-headline-accent'])
          </h1>
          <p class="page-hero-desc" data-reveal>{{ $page?->hero_description }}</p>
        </div>

        <div class="projects-hero-media-wrap">
          <div class="projects-hero-media curtain-reveal parallax-frame" data-reveal>
            <img src="{{ SiteContentService::resolveImageUrl($page?->hero_image) }}"
              alt="{{ $page?->hero_image_alt ?: 'Đội ngũ Bee Agency triển khai chiến dịch cho đối tác' }}" data-parallax loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Projects Grid -->
  <section class="section-pad projects-catalog-section" id="projectsSection">
    <div class="editorial-container">
      <div class="projects-grid" id="projectsGrid">
        @foreach($projects as $idx => $project)
          @php
            $catSlugs = $project->categories->pluck('slug')->implode(',');
          @endphp
          <article class="case-card filter-item"
            data-category="{{ $catSlugs }}"
            data-project-id="{{ $project->slug }}"
            data-cursor="view"
            data-reveal
            @if($idx % 2 === 1) data-reveal-delay="1" @endif>
            <div class="case-card-media curtain-reveal parallax-frame">
              <img src="{{ SiteContentService::resolveImageUrl($project->image) }}"
                alt="{{ $project->client }}" data-parallax loading="lazy">
            </div>
            <div class="case-card-body">
              <h2 class="case-card-title">{{ $project->title }}</h2>
              <p class="case-card-summary">{{ $project->summary }}</p>
            </div>
          </article>
        @endforeach
      </div>
      <nav class="editorial-pagination" id="projectsPagination" aria-label="Phân trang dự án"></nav>
    </div>
  </section>
@endsection
