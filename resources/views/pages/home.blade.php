@php
  use App\Services\SiteContentService;
  $sec = $page?->sections ?? [];
  $logoUrl = SiteContentService::resolveImageUrl($siteSettings['site_logo'] ?? '/assets/images/logo.jpg');
  $brandName = trim(($siteSettings['brand_main'] ?? 'Bee') . ' ' . ($siteSettings['brand_accent'] ?? 'Agency'));
@endphp
@extends('layouts.app')

@section('title', $page?->seo_title ?: 'Bee Agency - Agency Sáng Tạo & Tiếp Thị Hiệu Suất')
@section('meta_description', $page?->seo_description ?: 'Bee Agency kiến tạo chiến lược thương hiệu, sáng tạo đa nền tảng và tăng trưởng hiệu suất thực chiến cho doanh nghiệp hiện đại.')
@section('body_class', 'page-home')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@push('head_scripts')
  <script src="{{ asset('js/animations.js') }}"></script>
@endpush

@section('footer_animations', '')

@push('preloader')
  <!-- Minimalist Preloader (First Home Visit Only) -->
  <div class="site-preloader" aria-hidden="true">
    <div class="preloader-brand">
      <img src="{{ $logoUrl }}" alt="{{ $brandName }}" class="preloader-logo">
      <span class="preloader-name">{{ $brandName }}</span>
    </div>
    <div class="preloader-bar-track">
      <div class="preloader-bar-fill"></div>
    </div>
  </div>
@endpush

@section('content')
  <!-- 1. Editorial Hero Section with Interactive Brand Glow -->
  <section class="home-hero">
    <div class="hero-brand-glow" aria-hidden="true"></div>
    <div class="editorial-container home-hero-inner">
      <h1 class="hero-headline split-reveal" data-hero-reveal>
        @include('partials.hero-lines', ['lines' => $page?->hero_lines ?? [], 'accentClass' => 'hero-headline-accent'])
      </h1>

      <div class="hero-bottom-bar" data-reveal>
        <p class="hero-lead">{{ $page?->hero_description }}</p>
        <div class="hero-cta-group">
          @php
            $primaryUrl = trim((string) ($sec['hero_primary_cta_url'] ?? ''));
            $secondaryUrl = trim((string) ($sec['hero_secondary_cta_url'] ?? ''));
            $primaryIsExternal = str_starts_with($primaryUrl, 'http://') || str_starts_with($primaryUrl, 'https://');
            $secondaryIsExternal = str_starts_with($secondaryUrl, 'http://') || str_starts_with($secondaryUrl, 'https://');
          @endphp

          @if($primaryUrl !== '' && $primaryUrl !== '#consultationModal')
            <a href="{{ $primaryUrl }}" class="btn-editorial btn-editorial--primary" data-magnetic
              @if($primaryIsExternal) target="_blank" rel="noopener noreferrer" @endif>
              {{ $sec['hero_primary_cta'] ?? 'Khởi động chiến dịch' }}
              <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
            </a>
          @else
            <button type="button" class="btn-editorial btn-editorial--primary" data-magnetic data-bs-toggle="modal"
              data-bs-target="#consultationModal">
              {{ $sec['hero_primary_cta'] ?? 'Khởi động chiến dịch' }}
              <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
            </button>
          @endif

          @if($secondaryUrl === '#consultationModal')
            <button type="button" class="btn-editorial btn-editorial--outline" data-magnetic data-bs-toggle="modal"
              data-bs-target="#consultationModal">
              {{ $sec['hero_secondary_cta'] ?? 'Xem hồ sơ dự án' }}
            </button>
          @else
            <a href="{{ $secondaryUrl !== '' ? $secondaryUrl : route('projects') }}" class="btn-editorial btn-editorial--outline" data-magnetic
              @if($secondaryIsExternal) target="_blank" rel="noopener noreferrer" @endif>
              {{ $sec['hero_secondary_cta'] ?? 'Xem hồ sơ dự án' }}
            </a>
          @endif
        </div>
      </div>
    </div>
  </section>

  <!-- 2. Manifesto (Scroll-Scrub Text) & Performance Metrics -->
  <section class="section-pad surface-warm">
    <div class="editorial-container">
      <div class="manifesto-grid">
        <div>
          <span class="eyebrow">{{ $sec['manifesto_eyebrow'] ?? 'Tuyên ngôn làm nghề' }}</span>
        </div>
        <div>
          <p class="manifesto-scrub">
            {!! SiteContentService::formatHighlightMarkup($sec['manifesto_text'] ?? '', 'mark', 'manifesto-highlight') !!}
          </p>
        </div>
      </div>

      <div class="metrics-grid">
        @foreach($metrics as $idx => $metric)
          <div class="metric-item" data-reveal @if($idx > 0) data-reveal-delay="{{ $idx }}" @endif>
            <div class="metric-value"
              data-counter
              data-target="{{ $metric->target_value }}"
              @if($metric->prefix) data-prefix="{{ $metric->prefix }}" @endif
              @if($metric->suffix) data-suffix="{{ $metric->suffix }}" @endif>{{ $metric->prefix }}{{ $metric->target_value }}{{ $metric->suffix }}</div>
            <p class="metric-label">{{ $metric->label }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- 3. Featured Projects (Stacked Deck Carousel) -->
  <section class="section-pad">
    <div class="editorial-container">
      <div class="section-header-row" data-reveal>
        <div>
          <h2 class="eyebrow mb-0">{{ $sec['projects_eyebrow'] ?? 'Dự án tiêu biểu' }}</h2>
        </div>
        <a href="{{ route('projects') }}" class="btn-editorial btn-editorial--outline" data-magnetic>
          {{ $sec['projects_cta'] ?? 'Tất cả dự án' }}
          <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
        </a>
      </div>

      <div class="projects-deck-stage" data-projects-deck data-reveal>
        <div class="projects-deck">
          @foreach($featuredProjects as $idx => $project)
            <article class="deck-card" data-stack-pos="{{ $idx }}" data-project-id="{{ $project->slug }}" data-cursor="view">
              <div class="deck-card-media">
                <img src="{{ SiteContentService::resolveImageUrl($project->image) }}"
                  alt="{{ $project->client }} — {{ $project->title }}" loading="lazy">
              </div>
              <div class="deck-card-panel">
                <div class="deck-card-top">
                  <span class="deck-card-action" aria-hidden="true">@include('partials.icon-arrow-ext')</span>
                </div>
                <div class="deck-card-body">
                  <h3 class="deck-card-title">{{ $project->client }}</h3>
                  <p class="deck-card-excerpt">{{ $project->summary }}</p>
                </div>
              </div>
            </article>
          @endforeach
        </div>

        <!-- Floating Deck Navigation Controls -->
        <div class="deck-controls" aria-label="Điều hướng dự án tiêu biểu">
          <button type="button" class="deck-nav-btn" data-deck-prev aria-label="Dự án trước">@include('partials.icon-arrow-left')</button>
          <button type="button" class="deck-nav-btn" data-deck-next aria-label="Dự án tiếp theo">@include('partials.icon-arrow-right')</button>
          <span class="deck-counter" data-deck-counter>1 / {{ max(1, $featuredProjects->count()) }}</span>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Core Services Preview (Sticky Stacking Cards) -->
  <section class="section-pad surface-warm">
    <div class="editorial-container">
      <div class="section-header-row" data-reveal>
        <div>
          <h2 class="eyebrow mb-0">{{ $sec['services_eyebrow'] ?? 'Năng lực cốt lõi' }}</h2>
        </div>
        <a href="{{ route('services') }}" class="btn-editorial btn-editorial--outline" data-magnetic>
          {{ $sec['services_cta'] ?? 'Khám phá chi tiết' }}
          <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
        </a>
      </div>

      <div class="capabilities-stack">
        @foreach($services as $service)
          <a href="{{ route('services') }}" class="capability-card" data-cursor="view">
            <div class="capability-card-left">
              <div class="capability-card-head">
                <span class="capability-num">{{ $service->number_label }}</span>
                <h3 class="capability-title">{{ $service->title }}</h3>
              </div>
              <div class="capability-card-body">
                <p class="capability-desc">{{ $service->short_description ?: $service->description }}</p>
              </div>
            </div>
            <div class="capability-card-media">
              <div class="capability-circle">
                <img src="{{ SiteContentService::resolveImageUrl($service->image) }}"
                  alt="{{ $service->title }}" loading="lazy">
              </div>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  <!-- 5. Scroll-Direction Kinetic Marquee -->
  <section class="ticker-band" aria-label="Dải từ khóa năng lực Bee Agency">
    <div class="kinetic-marquee">
      <div class="marquee-track">
        <div class="marquee-group">
          @foreach($keywords as $kw)
            <span class="ticker-word">{{ $kw->word }}</span>
            <span class="ticker-dot" aria-hidden="true"></span>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <!-- 6. Latest News & Insights (3 Articles) -->
  <section class="section-pad">
    <div class="editorial-container">
      <div class="section-header-row" data-reveal>
        <div>
          <h2 class="eyebrow mb-0">{{ $sec['news_eyebrow'] ?? 'Góc nhìn & Phân tích' }}</h2>
        </div>
        <a href="{{ route('news') }}" class="btn-editorial btn-editorial--outline" data-magnetic>
          {{ $sec['news_cta'] ?? 'Xem tất cả bài viết' }}
          <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
        </a>
      </div>

      <div class="row g-4">
        @foreach($latestArticles as $idx => $article)
          <div class="{{ $idx === 2 ? 'col-lg-4 col-md-12' : 'col-lg-4 col-md-6' }}" data-reveal @if($idx > 0) data-reveal-delay="{{ $idx }}" @endif>
            <article class="news-preview-card" data-article-id="{{ $article->slug }}" data-cursor="explore">
              <div class="news-preview-img-wrap curtain-reveal">
                <img src="{{ SiteContentService::resolveImageUrl($article->image) }}"
                  alt="{{ $article->title }}" loading="lazy">
              </div>
              <div class="news-preview-meta">
                <span>{{ $article->display_date }}</span>
              </div>
              <h3 class="news-preview-title">{{ $article->title }}</h3>
              <p class="news-preview-excerpt">{{ $article->excerpt }}</p>
            </article>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection
