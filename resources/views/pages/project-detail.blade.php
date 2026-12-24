@php
  use App\Services\SiteContentService;
  $sec = $page?->sections ?? [];
@endphp
@extends('layouts.app')

@section('title', $project->seo_title ?: "{$project->title} — {$project->client} | Bee Agency")
@section('meta_description', $project->seo_description ?: $project->summary)
@section('body_class', 'page-project-detail')
@section('body_id', 'projectDetailPage')

@push('body_attrs')
  data-project-id="{{ $project->slug }}"
@endpush

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/projects.css') }}">
  <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
@endpush

@section('content')
  <!-- 1. Project Detail Hero -->
  <section class="page-hero detail-hero">
    <div class="editorial-container">
      <h1 class="detail-title" data-pd-title data-reveal>{{ $project->title }}</h1>

      <div class="detail-hero-media-wrap" data-reveal>
        <div class="detail-hero-media parallax-frame">
          <img src="{{ SiteContentService::resolveImageUrl($project->image) }}" alt="{{ $project->client }} — {{ $project->title }}" data-pd-image data-parallax>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. Case Study Story (01, 02, 03) -->
  <section class="section-pad detail-story-section">
    <div class="editorial-container">
      <div class="detail-story-list">
        <article class="detail-story-block" data-reveal>
          <div class="detail-story-head">
            <span class="detail-story-num">01</span>
            <h2 class="detail-story-title">{{ $sec['detail_step_1_title'] ?? 'Bối cảnh' }}</h2>
          </div>
          <p class="detail-story-text" data-pd-background>{{ $project->background }}</p>
        </article>

        <article class="detail-story-block" data-reveal data-reveal-delay="1">
          <div class="detail-story-head">
            <span class="detail-story-num">02</span>
            <h2 class="detail-story-title">{{ $sec['detail_step_2_title'] ?? 'Thách thức' }}</h2>
          </div>
          <p class="detail-story-text" data-pd-challenge>{{ $project->challenge }}</p>
        </article>

        <article class="detail-story-block" data-reveal data-reveal-delay="2">
          <div class="detail-story-head">
            <span class="detail-story-num">03</span>
            <h2 class="detail-story-title">{{ $sec['detail_step_3_title'] ?? 'Giải pháp từ Bee Agency' }}</h2>
          </div>
          <p class="detail-story-text" data-pd-solution>{{ $project->solution }}</p>
        </article>
      </div>
    </div>
  </section>

  <!-- 3. Related Projects -->
  <section class="section-pad surface-warm detail-related-section">
    <div class="editorial-container">
      <div class="detail-related-head" data-reveal>
        <h2 class="eyebrow mb-0">{{ $sec['related_eyebrow'] ?? 'Dự án liên quan' }}</h2>
        <a href="{{ route('projects') }}" class="btn-editorial btn-editorial--outline btn-editorial--sm" data-magnetic>
          {{ $sec['related_cta'] ?? 'Xem tất cả dự án' }}
          <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
        </a>
      </div>

      <div class="related-carousel-stage" data-related-carousel>
        <button type="button" class="related-nav-btn related-nav-btn--prev" data-related-prev
          aria-label="Dự án trước">
          @include('partials.icon-arrow-left')
        </button>

        <div class="related-carousel-viewport">
          <div class="related-carousel-track related-projects-track" id="relatedProjectsGrid">
            @foreach($relatedProjects as $related)
              <a href="{{ route('projects.show', $related->slug) }}" class="case-card" data-cursor="view">
                <div class="case-card-media parallax-frame">
                  <img src="{{ SiteContentService::resolveImageUrl($related->image) }}" alt="{{ $related->client }}" loading="lazy">
                </div>
                <div class="case-card-body">
                  <h3 class="case-card-title">{{ $related->title }}</h3>
                  <p class="case-card-summary">{{ $related->summary }}</p>
                </div>
              </a>
            @endforeach
          </div>
        </div>

        <button type="button" class="related-nav-btn related-nav-btn--next" data-related-next
          aria-label="Dự án tiếp theo">
          @include('partials.icon-arrow-right')
        </button>
      </div>
    </div>
  </section>
@endsection
