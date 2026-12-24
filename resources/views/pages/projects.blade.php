@extends('layouts.app')

@section('title', 'Dự án tiêu biểu — Bee Agency')
@section('meta_description', 'Khám phá các chiến dịch Branding, Performance Marketing, Social & Content và Creative Production thực chiến bởi Bee Agency.')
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
            <span class="split-line"><span class="split-line-inner">Những chiến dịch</span></span>
            <span class="split-line"><span class="split-line-inner">chứng minh bằng</span></span>
            <span class="split-line"><span class="split-line-inner"><span class="projects-headline-accent">con số thực tế.</span></span></span>
          </h1>
          <p class="page-hero-desc" data-reveal>
            Mỗi dự án là một bài toán tăng trưởng riêng biệt — nơi chiến lược, sáng tạo và tối ưu chuyển đổi kết hợp
            chặt chẽ. Nhấn vào từng thẻ để xem chi tiết hồ sơ dự án.
          </p>
        </div>

        <div class="projects-hero-media-wrap">
          <div class="projects-hero-media curtain-reveal parallax-frame" data-reveal>
            <img src="https://images.unsplash.com/photo-1603201667230-bd139210db18?auto=format&fit=crop&w=1200&q=85"
              alt="Đội ngũ Bee Agency triển khai chiến dịch cho đối tác" data-parallax loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Projects Grid -->
  <section class="section-pad projects-catalog-section" id="projectsSection">
    <div class="editorial-container">
      <div class="projects-grid" id="projectsGrid">
        <!-- Case 1 -->
        <article class="case-card filter-item" data-category="branding,social" data-project-id="solara-skincare"
          data-cursor="view" data-reveal>
          <div class="case-card-media curtain-reveal parallax-frame">
            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1200&q=85"
              alt="Solara Botanics" data-parallax loading="lazy">
          </div>
          <div class="case-card-body">
            <h2 class="case-card-title">Tái định vị thương hiệu mỹ phẩm thuần chay cho thế hệ Gen Z</h2>
            <p class="case-card-summary">Chuẩn hóa nhận diện thị giác tối giản, chiến dịch "Rạng rỡ không ồn ào" và
              phễu thương mại điện tử trực tiếp.</p>
          </div>
        </article>

        <!-- Case 2 -->
        <article class="case-card filter-item" data-category="performance" data-project-id="kinetix-fintech"
          data-cursor="view" data-reveal data-reveal-delay="1">
          <div class="case-card-media curtain-reveal parallax-frame">
            <img src="https://images.unsplash.com/photo-1556742504-16b083241fab?auto=format&fit=crop&w=1200&q=85"
              alt="Kinetix Pay" data-parallax loading="lazy">
          </div>
          <div class="case-card-body">
            <h2 class="case-card-title">Chiến lược tăng trưởng người dùng đa kênh &amp; tối ưu chi phí thực chiến</h2>
            <p class="case-card-summary">Xây dựng ma trận thử nghiệm sáng tạo và hệ thống đo lường giúp thu hút
              48.500+ tài khoản doanh nghiệp vừa và nhỏ.</p>
          </div>
        </article>

        <!-- Case 3 -->
        <article class="case-card filter-item" data-category="social,production" data-project-id="aura-coffee"
          data-cursor="view" data-reveal>
          <div class="case-card-media curtain-reveal parallax-frame">
            <img src="https://images.unsplash.com/photo-1512034400317-de97d7d6c3ed?auto=format&fit=crop&w=1200&q=85"
              alt="Aura Roastery" data-parallax loading="lazy">
          </div>
          <div class="case-card-body">
            <h2 class="case-card-title">Hệ sinh thái video ngắn &amp; cộng đồng yêu cà phê đặc sản</h2>
            <p class="case-card-summary">Vận hành phòng sản xuất TikTok &amp; Reels định kỳ, biến câu chuyện rang xay
              thủ công thành lưu lượng khách hàng thực.</p>
          </div>
        </article>

        <!-- Case 4 -->
        <article class="case-card filter-item" data-category="production,branding" data-project-id="velo-mobility"
          data-cursor="view" data-reveal data-reveal-delay="1">
          <div class="case-card-media curtain-reveal parallax-frame">
            <img src="https://images.unsplash.com/photo-1554048612-b6a482bc67e5?auto=format&fit=crop&w=1200&q=85"
              alt="Velo Urban Mobility" data-parallax loading="lazy">
          </div>
          <div class="case-card-body">
            <h2 class="case-card-title">Phim thương hiệu &amp; bộ nhận diện ra mắt xe điện đô thị thế hệ mới</h2>
            <p class="case-card-summary">Sản xuất phim quảng cáo 60 giây, hình ảnh ngoài trời và chiến dịch báo chí
              công nghệ tạo bùng nổ đặt trước.</p>
          </div>
        </article>

        <!-- Case 5 -->
        <article class="case-card filter-item" data-category="branding" data-project-id="nordic-living"
          data-cursor="view" data-reveal>
          <div class="case-card-media curtain-reveal parallax-frame">
            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=85"
              alt="Moda Living Space" data-parallax loading="lazy">
          </div>
          <div class="case-card-body">
            <h2 class="case-card-title">Tái thiết kế trải nghiệm thương hiệu nội thất kiến trúc đương đại</h2>
            <p class="case-card-summary">Bộ quy chuẩn thương hiệu biên tập, ấn phẩm số và chiến dịch tiếp cận giới
              kiến trúc sư &amp; chủ đầu tư.</p>
          </div>
        </article>

        <!-- Case 6 -->
        <article class="case-card filter-item" data-category="performance,social" data-project-id="pulse-tech"
          data-cursor="view" data-reveal data-reveal-delay="1">
          <div class="case-card-media curtain-reveal parallax-frame">
            <img src="https://images.unsplash.com/photo-1542744173-05336fcc7ad4?auto=format&fit=crop&w=1200&q=85"
              alt="Pulse Workspace" data-parallax loading="lazy">
          </div>
          <div class="case-card-body">
            <h2 class="case-card-title">Chiến dịch đa kênh thu hút 15.000+ thành viên không gian làm việc</h2>
            <p class="case-card-summary">Phễu khách hàng đa điểm chạm Google Search, LinkedIn và tiếp thị lại động tại
              3 chi nhánh mới.</p>
          </div>
        </article>
      </div>
      <nav class="editorial-pagination" id="projectsPagination" aria-label="Phân trang dự án"></nav>
    </div>
  </section>
@endsection

