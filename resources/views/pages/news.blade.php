@php
  use App\Services\SiteContentService;
  $sec = $page?->sections ?? [];
@endphp
@extends('layouts.app')

@section('title', $page?->seo_title ?: 'Tin tức & Góc nhìn - Bee Agency')
@section('meta_description', $page?->seo_description ?: 'Tin tức hoạt động, góc nhìn thị trường và phân tích chuyên sâu về chiến lược thương hiệu từ Bee Agency.')
@section('body_class', 'page-news')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/news.css') }}">
@endpush

@section('content')
  <!-- 1. Page Hero (Asymmetric Editorial Split) -->
  <section class="page-hero page-hero--glow news-hero">
    <div class="editorial-container">
      <div class="news-hero-grid">
        <div class="news-hero-content">
          <h1 class="page-hero-title split-reveal" data-hero-reveal>
            @include('partials.hero-lines', ['lines' => $page?->hero_lines ?? [], 'accentClass' => 'news-headline-accent'])
          </h1>
          <p class="page-hero-desc" data-reveal>{{ $page?->hero_description }}</p>
        </div>

        <div class="news-hero-media-wrap">
          <div class="news-hero-media curtain-reveal parallax-frame" data-reveal>
            <img src="{{ SiteContentService::resolveImageUrl($page?->hero_image) }}"
              alt="{{ $page?->hero_image_alt ?: 'Đội ngũ Bee Agency trao đổi góc nhìn chiến lược' }}" data-parallax loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. Featured Article -->
  @if($featuredArticle)
    <section class="news-featured-section">
      <div class="editorial-container">
        <article class="featured-article-card" data-article-id="{{ $featuredArticle->slug }}" data-cursor="explore"
          data-reveal>
          <div class="featured-article-media curtain-reveal">
            <img src="{{ SiteContentService::resolveImageUrl($featuredArticle->image) }}"
              alt="{{ $featuredArticle->title }}" loading="lazy">
          </div>
          <div class="featured-article-body">
            <div class="article-meta-line">
              <span class="tag-pill tag-pill--yellow">{{ $sec['featured_badge'] ?? 'Bài viết nổi bật' }}</span>
              <span>{{ $featuredArticle->display_date }}</span>
            </div>
            <h2 class="featured-article-title">{{ $featuredArticle->title }}</h2>
            <p class="featured-article-excerpt">{{ $featuredArticle->excerpt }}</p>
          </div>
        </article>
      </div>
    </section>
  @endif

  <!-- 3. Category Filter & Paginated Articles Grid -->
  <section class="section-pad news-catalog-section">
    <div class="editorial-container">
      <div class="news-toolbar" data-reveal>
        <div class="filter-bar" data-news-filter>
          <button type="button" class="filter-btn is-active" data-filter="all">Tất cả</button>
          @foreach($categories as $category)
            <button type="button" class="filter-btn" data-filter="{{ $category->name }}">{{ $category->name }}</button>
          @endforeach
        </div>
      </div>

      <script id="newsArticlesData" type="application/json">@json($articlesPayload)</script>
      <div class="news-grid" id="newsGrid"></div>
      <nav class="editorial-pagination" id="newsPagination" aria-label="Phân trang bài viết"></nav>
    </div>
  </section>
@endsection
