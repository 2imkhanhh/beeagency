@extends('layouts.app')

@section('title', 'Tin tức & Góc nhìn - Bee Agency')
@section('meta_description', 'Tin tức hoạt động, góc nhìn thị trường và phân tích chuyên sâu về chiến lược thương hiệu từ Bee Agency.')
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
            <span class="split-line"><span class="split-line-inner">Góc nhìn từ thực tế</span></span>
            <span class="split-line"><span class="split-line-inner">làm nghề &amp; chuyển động</span></span>
            <span class="split-line"><span class="split-line-inner"><span class="news-headline-accent">thị trường Việt Nam.</span></span></span>
          </h1>
          <p class="page-hero-desc" data-reveal>
            Tổng hợp các phân tích xu hướng, bài học triển khai chiến dịch thực chiến và những cập nhật mới nhất từ
            đội ngũ Bee Agency.
          </p>
        </div>

        <div class="news-hero-media-wrap">
          <div class="news-hero-media curtain-reveal parallax-frame" data-reveal>
            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=85"
              alt="Đội ngũ Bee Agency trao đổi góc nhìn chiến lược" data-parallax loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. Featured Article -->
  <section class="news-featured-section">
    <div class="editorial-container">
      <article class="featured-article-card" data-article-id="attention-economics-2026" data-cursor="explore"
        data-reveal>
        <div class="featured-article-media curtain-reveal">
          <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1400&q=85"
            alt="Kinh tế học sự chú ý" loading="lazy">
        </div>
        <div class="featured-article-body">
          <div class="article-meta-line">
            <span class="tag-pill tag-pill--yellow">Bài viết nổi bật</span>
            <span>28 Tháng 11, 2026</span>
          </div>
          <h2 class="featured-article-title">Kinh tế học sự chú ý: Vì sao lượt hiển thị không
            còn là thước đo vàng trong tiếp thị hiện đại?</h2>
          <p class="featured-article-excerpt">
            Khi người tiêu dùng lướt qua hàng ngàn thông điệp mỗi ngày, chất lượng sự chú ý thực sự mới là yếu tố
            quyết định hiệu quả đầu tư truyền thông.
          </p>
        </div>
      </article>
    </div>
  </section>

  <!-- 3. Category Filter & Paginated Articles Grid -->
  <section class="section-pad news-catalog-section">
    <div class="editorial-container">
      <div class="news-toolbar" data-reveal>
        <div class="filter-bar" data-news-filter>
          <button type="button" class="filter-btn is-active" data-filter="all">Tất cả</button>
          <button type="button" class="filter-btn" data-filter="Tin Bee Agency">Tin Bee Agency</button>
          <button type="button" class="filter-btn" data-filter="Xu hướng Thị trường">Xu hướng Thị trường</button>
          <button type="button" class="filter-btn" data-filter="Phân tích Chiến dịch">Phân tích Chiến dịch</button>
        </div>
      </div>

      <div class="news-grid" id="newsGrid"></div>
      <nav class="editorial-pagination" id="newsPagination" aria-label="Phân trang bài viết"></nav>
    </div>
  </section>
@endsection

