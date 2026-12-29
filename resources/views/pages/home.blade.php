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

  <!-- 3. Featured Projects (Portrait Organic-Mask Showcase) -->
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

      <div class="portrait-projects-stage" data-related-carousel data-reveal>
        <!-- Shared Organic SVG Clip Paths -->
        <svg class="portrait-clip-defs" aria-hidden="true" focusable="false">
          <defs>
            <clipPath id="bee-portrait-clip-0" clipPathUnits="objectBoundingBox">
              <path d="M 0.34 0.04 C 0.31 0.25 0.21 0.34 0.16 0.43 C 0.13 0.50 0.20 0.54 0.35 0.55 L 0.88 0.59 C 0.94 0.59 0.96 0.56 0.96 0.49 L 0.96 0.11 C 0.96 0.05 0.92 0.03 0.86 0.03 L 0.40 0.03 C 0.36 0.03 0.35 0.03 0.34 0.04 Z"/>
              <path d="M 0.03 0.56 C 0.26 0.51 0.47 0.55 0.62 0.65 C 0.72 0.72 0.74 0.81 0.71 0.97 L 0.09 0.97 C 0.04 0.97 0.03 0.94 0.03 0.89 Z"/>
            </clipPath>
            <clipPath id="bee-portrait-clip-1" clipPathUnits="objectBoundingBox">
              <path d="M 0.03 0.09 C 0.03 0.04 0.06 0.03 0.12 0.03 L 0.48 0.03 C 0.56 0.03 0.62 0.08 0.65 0.18 L 0.73 0.44 C 0.76 0.55 0.70 0.61 0.56 0.61 L 0.11 0.61 C 0.05 0.61 0.03 0.58 0.03 0.52 Z"/>
              <path d="M 0.35 0.73 C 0.35 0.66 0.41 0.64 0.50 0.64 L 0.89 0.64 C 0.95 0.64 0.97 0.67 0.97 0.73 L 0.97 0.90 C 0.97 0.95 0.93 0.97 0.87 0.97 L 0.43 0.97 C 0.37 0.97 0.35 0.94 0.35 0.88 Z"/>
            </clipPath>
            <clipPath id="bee-portrait-clip-2" clipPathUnits="objectBoundingBox">
              <path d="M 0.36 0.08 C 0.36 0.04 0.39 0.03 0.45 0.03 L 0.89 0.03 C 0.95 0.03 0.97 0.06 0.97 0.12 L 0.97 0.33 C 0.97 0.38 0.93 0.40 0.85 0.40 L 0.45 0.37 C 0.38 0.36 0.36 0.32 0.36 0.25 Z"/>
              <path d="M 0.03 0.43 C 0.03 0.38 0.07 0.36 0.15 0.37 L 0.72 0.43 C 0.84 0.44 0.91 0.52 0.92 0.66 L 0.94 0.90 C 0.94 0.95 0.90 0.97 0.84 0.97 L 0.11 0.97 C 0.05 0.97 0.03 0.94 0.03 0.88 Z"/>
            </clipPath>
          </defs>
        </svg>

        <div class="portrait-carousel-viewport">
          <div id="featuredProjectsGrid" class="portrait-projects-track">
            @foreach($featuredProjects as $idx => $project)
              @php
                $variant = $idx % 3;
                $numStr = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
              @endphp
              <article
                class="portrait-project-card portrait-project-card--v{{ $variant }}"
                data-project-id="{{ $project->slug }}"
                data-cursor="view"
                data-portrait-tilt>
                <div class="portrait-card-media portrait-card-media--v{{ $variant }}">
                  <img src="{{ SiteContentService::resolveImageUrl($project->image) }}"
                    alt="{{ $project->client }} — {{ $project->title }}" loading="lazy">
                </div>

                @if($variant === 1)
                  <div class="portrait-card-content portrait-card-content--top">
                    <h3 class="portrait-card-title">{{ $numStr }}/ {{ $project->client }}</h3>
                  </div>

                  <div class="portrait-card-bar portrait-card-bar--bottom">
                    <span class="portrait-arrow-circle" aria-hidden="true">@include('partials.icon-arrow-ext')</span>
                  </div>
                @else
                  <div class="portrait-card-bar portrait-card-bar--top">
                    <span class="portrait-arrow-circle" aria-hidden="true">@include('partials.icon-arrow-ext')</span>
                  </div>

                  <div class="portrait-card-content portrait-card-content--bottom">
                    <h3 class="portrait-card-title">{{ $numStr }}/ {{ $project->client }}</h3>
                  </div>
                @endif
              </article>
            @endforeach
          </div>
        </div>

        @if($featuredProjects->count() > 1)
          <div class="portrait-carousel-controls" aria-label="Điều hướng dự án tiêu biểu">
            <button type="button" class="related-nav-btn" data-related-prev aria-label="Dự án trước">@include('partials.icon-arrow-left')</button>
            <button type="button" class="related-nav-btn" data-related-next aria-label="Dự án tiếp theo">@include('partials.icon-arrow-right')</button>
          </div>
        @endif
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

  <!-- 5. Client Partners Kinetic Marquee -->
  @include('partials.partners-marquee', [
    'partners' => $partners,
    'eyebrow' => ($sec['partners_eyebrow'] ?? null) ?: 'Đối tác & Thương hiệu đồng hành',
    'sectionClass' => 'section-pad pt-0 surface-warm border-top-subtle',
  ])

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

  @php
    $rawVideoUrl = array_key_exists('video_url', $sec)
      ? $sec['video_url']
      : 'https://www.youtube.com/watch?v=IqrlWBKqAqc';
    $videoEmbed = SiteContentService::resolveVideoEmbed($rawVideoUrl);
    $videoEyebrow = ($sec['video_eyebrow'] ?? null) ?: 'TVC giới thiệu';
  @endphp
  @if($videoEmbed)
    <!-- 7. Featured Agency TVC Video (16:9 Landscape) -->
    <section class="section-pad surface-warm">
      <div class="editorial-container">
        <div class="home-video-head" data-reveal>
          <span class="eyebrow">{{ $videoEyebrow }}</span>
        </div>

        <div class="home-video-frame" data-reveal>
          @if($videoEmbed['type'] === 'iframe')
            <iframe
              src="{{ $videoEmbed['src'] }}"
              title="{{ $videoEyebrow }}"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              referrerpolicy="strict-origin-when-cross-origin"
              allowfullscreen
              loading="lazy"></iframe>
          @else
            <video src="{{ $videoEmbed['src'] }}" controls playsinline preload="metadata"></video>
          @endif
        </div>
      </div>
    </section>
  @endif
@endsection
