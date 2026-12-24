@extends('layouts.app')

@section('title', 'Chi tiết bài viết — Bee Agency')
@section('meta_description', 'Phân tích chuyên sâu, góc nhìn thị trường và bài học triển khai chiến dịch thực chiến từ Bee Agency.')
@section('body_class', 'page-article-detail')
@section('body_id', 'articleDetailPage')

@push('body_attrs')
  data-article-id="{{ $articleSlug }}"
@endpush

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/news.css') }}">
  <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
@endpush

@section('content')
  <!-- 1. Article Hero -->
  <section class="page-hero detail-hero">
    <div class="editorial-container">
      <div class="detail-title-row" data-reveal>
        <h1 class="detail-title" data-ad-title>Tiêu đề bài viết</h1>
        <span class="detail-meta-text detail-article-date" data-ad-date>Ngày đăng</span>
      </div>
      <p class="detail-lead" data-ad-excerpt data-reveal></p>

      <div class="detail-hero-media-wrap" data-reveal>
        <div class="detail-hero-media parallax-frame">
          <img src="" alt="" data-ad-image data-parallax>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. Article Body -->
  <section class="article-prose-section">
    <div class="editorial-container">
      <div class="article-prose-wrap">
        <article class="article-prose" data-ad-body data-reveal></article>
      </div>
    </div>
  </section>

  <!-- 3. Related Articles -->
  <section class="section-pad surface-warm detail-related-section">
    <div class="editorial-container">
      <div class="detail-related-head" data-reveal>
        <h2 class="eyebrow mb-0">Bài viết liên quan</h2>
        <a href="{{ route('news') }}" class="btn-editorial btn-editorial--outline btn-editorial--sm" data-magnetic>
          Xem tất cả bài viết
          <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
        </a>
      </div>
      <div class="related-carousel-stage" data-related-carousel>
        <button type="button" class="related-nav-btn related-nav-btn--prev" data-related-prev
          aria-label="Bài viết trước">
          @include('partials.icon-arrow-left')
        </button>

        <div class="related-carousel-viewport">
          <div class="related-carousel-track related-articles-track" id="relatedArticlesGrid"></div>
        </div>

        <button type="button" class="related-nav-btn related-nav-btn--next" data-related-next
          aria-label="Bài viết tiếp theo">
          @include('partials.icon-arrow-right')
        </button>
      </div>
    </div>
  </section>
@endsection

