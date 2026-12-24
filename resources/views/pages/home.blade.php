@extends('layouts.app')

@section('title', 'Bee Agency - Agency Sáng Tạo & Tiếp Thị Hiệu Suất')
@section('meta_description', 'Bee Agency kiến tạo chiến lược thương hiệu, sáng tạo đa nền tảng và tăng trưởng hiệu suất thực chiến cho doanh nghiệp hiện đại.')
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
      <img src="{{ asset('assets/images/logo.jpg') }}" alt="Bee Agency" class="preloader-logo">
      <span class="preloader-name">Bee Agency</span>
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
        <span class="split-line"><span class="split-line-inner">Biến sự chú ý</span></span>
        <span class="split-line"><span class="split-line-inner">thành <span class="hero-headline-accent">tăng
              trưởng</span></span></span>
        <span class="split-line"><span class="split-line-inner">bền vững.</span></span>
      </h1>

      <div class="hero-bottom-bar" data-reveal>
        <p class="hero-lead">
          Bee Agency kết hợp tư duy chiến lược sắc bén, sáng tạo giàu tính biên tập và hệ thống tối ưu hiệu suất dữ
          liệu để đưa thương hiệu Việt vươn tầm dẫn đầu.
        </p>
        <div class="hero-cta-group">
          <button type="button" class="btn-editorial btn-editorial--primary" data-magnetic data-bs-toggle="modal"
            data-bs-target="#consultationModal">
            Khởi động chiến dịch
            <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
          </button>
          <a href="{{ route('projects') }}" class="btn-editorial btn-editorial--outline" data-magnetic>
            Xem hồ sơ dự án
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. Manifesto (Scroll-Scrub Text) & Performance Metrics -->
  <section class="section-pad surface-warm">
    <div class="editorial-container">
      <div class="manifesto-grid">
        <div>
          <span class="eyebrow">Tuyên ngôn làm nghề</span>
        </div>
        <div>
          <p class="manifesto-scrub">
            Chúng tôi không sản xuất quảng cáo ồn ào trôi qua trong một cái lướt tay. Bee Agency kiến tạo <mark
              class="manifesto-highlight">trải nghiệm thương hiệu</mark> chạm đúng tâm lý, đo lường bằng <mark
              class="manifesto-highlight">dữ liệu thực chiến</mark> và chuyển hóa thành <mark
              class="manifesto-highlight">doanh thu đột phá</mark> cho đối tác.
          </p>
        </div>
      </div>

      <div class="metrics-grid">
        <div class="metric-item" data-reveal>
          <div class="metric-value" data-counter data-target="150" data-suffix="+">150+</div>
          <p class="metric-label">Chiến dịch truyền thông tích hợp &amp; hiệu suất triển khai thành công</p>
        </div>
        <div class="metric-item" data-reveal data-reveal-delay="1">
          <div class="metric-value" data-counter data-target="48" data-suffix="+">48+</div>
          <p class="metric-label">Thương hiệu bán lẻ trực tiếp, Bán lẻ &amp; Công nghệ đồng hành</p>
        </div>
        <div class="metric-item" data-reveal data-reveal-delay="2">
          <div class="metric-value" data-counter data-target="3.8" data-suffix="x">3.8x</div>
          <p class="metric-label">Tỷ suất hoàn vốn quảng cáo (ROAS) trung bình trên các chiến dịch</p>
        </div>
        <div class="metric-item" data-reveal data-reveal-delay="3">
          <div class="metric-value" data-counter data-target="94" data-suffix="%">94%</div>
          <p class="metric-label">Tỷ lệ khách hàng tiếp tục gia hạn hợp tác hàng năm</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. Featured Projects (Stacked Deck Carousel) -->
  <section class="section-pad">
    <div class="editorial-container">
      <div class="section-header-row" data-reveal>
        <div>
          <h2 class="eyebrow mb-0">Dự án tiêu biểu</h2>
        </div>
        <a href="{{ route('projects') }}" class="btn-editorial btn-editorial--outline" data-magnetic>
          Tất cả dự án
          <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
        </a>
      </div>

      <div class="projects-deck-stage" data-projects-deck data-reveal>
        <div class="projects-deck">
          <!-- Card 1 -->
          <article class="deck-card" data-stack-pos="0" data-project-id="solara-skincare" data-cursor="view">
            <div class="deck-card-media">
              <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1400&q=85"
                alt="Solara Botanics Rebranding Campaign" loading="lazy">
            </div>
            <div class="deck-card-panel">
              <div class="deck-card-top">
                <span class="deck-card-action" aria-hidden="true">@include('partials.icon-arrow-ext')</span>
              </div>
              <div class="deck-card-body">
                <h3 class="deck-card-title">Solara Botanics</h3>
                <p class="deck-card-excerpt">Tái định vị thương hiệu mỹ phẩm thuần chay cho thế hệ Gen Z với hệ thống
                  nhận diện tối giản và chiến dịch ra mắt "Tỏa sáng không ồn ào".</p>
              </div>
            </div>
          </article>

          <!-- Card 2 -->
          <article class="deck-card" data-stack-pos="1" data-project-id="kinetix-fintech" data-cursor="view">
            <div class="deck-card-media">
              <img src="https://images.unsplash.com/photo-1556742504-16b083241fab?auto=format&fit=crop&w=1200&q=85"
                alt="Kinetix Pay Performance Growth" loading="lazy">
            </div>
            <div class="deck-card-panel">
              <div class="deck-card-top">
                <span class="deck-card-action" aria-hidden="true">@include('partials.icon-arrow-ext')</span>
              </div>
              <div class="deck-card-body">
                <h3 class="deck-card-title">Kinetix Pay</h3>
                <p class="deck-card-excerpt">Chiến lược tăng trưởng người dùng đa kênh, xây dựng ma trận thử nghiệm
                  sáng tạo và tối ưu chi phí thu hút cho hơn 48.500 doanh nghiệp vừa và nhỏ.</p>
              </div>
            </div>
          </article>

          <!-- Card 3 -->
          <article class="deck-card" data-stack-pos="2" data-project-id="aura-coffee" data-cursor="view">
            <div class="deck-card-media">
              <img src="https://images.unsplash.com/photo-1512034400317-de97d7d6c3ed?auto=format&fit=crop&w=1200&q=85"
                alt="Aura Roastery Social Ecosystem" loading="lazy">
            </div>
            <div class="deck-card-panel">
              <div class="deck-card-top">
                <span class="deck-card-action" aria-hidden="true">@include('partials.icon-arrow-ext')</span>
              </div>
              <div class="deck-card-body">
                <h3 class="deck-card-title">Aura Roastery</h3>
                <p class="deck-card-excerpt">Hệ sinh thái nội dung video ngắn &amp; chuỗi phim kể chuyện "Chuyện đằng
                  sau mẻ rang" giúp tăng 140% lượt ghé cửa hàng từ mạng xã hội.</p>
              </div>
            </div>
          </article>

          <!-- Card 4 -->
          <article class="deck-card" data-stack-pos="3" data-project-id="velo-mobility" data-cursor="view">
            <div class="deck-card-media">
              <img src="https://images.unsplash.com/photo-1554048612-b6a482bc67e5?auto=format&fit=crop&w=1400&q=85"
                alt="Velo Mobility Brand Film" loading="lazy">
            </div>
            <div class="deck-card-panel">
              <div class="deck-card-top">
                <span class="deck-card-action" aria-hidden="true">@include('partials.icon-arrow-ext')</span>
              </div>
              <div class="deck-card-body">
                <h3 class="deck-card-title">Velo Urban Mobility</h3>
                <p class="deck-card-excerpt">Sản xuất trọn gói phim thương hiệu 60 giây, hình ảnh chủ đạo ngoài trời
                  và chiến dịch quan hệ công chúng ra mắt xe điện đô thị thế hệ mới.</p>
              </div>
            </div>
          </article>
        </div>

        <!-- Floating Deck Navigation Controls -->
        <div class="deck-controls" aria-label="Điều hướng dự án tiêu biểu">
          <button type="button" class="deck-nav-btn" data-deck-prev aria-label="Dự án trước">@include('partials.icon-arrow-left')</button>
          <button type="button" class="deck-nav-btn" data-deck-next aria-label="Dự án tiếp theo">@include('partials.icon-arrow-right')</button>
          <span class="deck-counter" data-deck-counter>1 / 4</span>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Core Services Preview (Sticky Stacking Cards) -->
  <section class="section-pad surface-warm">
    <div class="editorial-container">
      <div class="section-header-row" data-reveal>
        <div>
          <h2 class="eyebrow mb-0">Năng lực cốt lõi</h2>
        </div>
        <a href="{{ route('services') }}" class="btn-editorial btn-editorial--outline" data-magnetic>
          Khám phá chi tiết
          <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
        </a>
      </div>

      <div class="capabilities-stack">
        <a href="{{ route('services') }}" class="capability-card" data-cursor="view">
          <div class="capability-card-left">
            <div class="capability-card-head">
              <span class="capability-num">01</span>
              <h3 class="capability-title">Chiến lược &amp; Nhận diện Thương hiệu</h3>
            </div>
            <div class="capability-card-body">
              <p class="capability-desc">
                Xây dựng nền móng thương hiệu khác biệt từ nghiên cứu thị trường, chân dung khách hàng, định vị chiến
                lược đến hệ thống nhận diện thị giác và bộ quy chuẩn thương hiệu đồng nhất trên mọi điểm chạm.
              </p>
            </div>
          </div>
          <div class="capability-card-media">
            <div class="capability-circle">
              <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=900&q=85"
                alt="Chiến lược và Nhận diện Thương hiệu" loading="lazy">
            </div>
          </div>
        </a>

        <a href="{{ route('services') }}" class="capability-card" data-cursor="view">
          <div class="capability-card-left">
            <div class="capability-card-head">
              <span class="capability-num">02</span>
              <h3 class="capability-title">Quảng cáo Hiệu suất</h3>
            </div>
            <div class="capability-card-body">
              <p class="capability-desc">
                Thiết lập và tối ưu phễu chuyển đổi đa kênh Meta, Google, TikTok Ads dựa trên dữ liệu thực tế, liên
                tục thử nghiệm sáng tạo để giảm chi phí thu hút khách hàng và tối đa hóa tỷ suất hoàn vốn.
              </p>
            </div>
          </div>
          <div class="capability-card-media">
            <div class="capability-circle">
              <img src="https://images.unsplash.com/photo-1542744173-05336fcc7ad4?auto=format&fit=crop&w=900&q=85"
                alt="Quảng cáo Hiệu suất" loading="lazy">
            </div>
          </div>
        </a>

        <a href="{{ route('services') }}" class="capability-card" data-cursor="view">
          <div class="capability-card-left">
            <div class="capability-card-head">
              <span class="capability-num">03</span>
              <h3 class="capability-title">Quản trị Mạng xã hội</h3>
            </div>
            <div class="capability-card-body">
              <p class="capability-desc">
                Biến các kênh mạng xã hội thành tạp chí thương hiệu có bản sắc riêng: xây dựng nội dung định kỳ,
                phát triển cộng đồng trung thành và triển khai chiến lược hợp tác người ảnh hưởng tự nhiên.
              </p>
            </div>
          </div>
          <div class="capability-card-media">
            <div class="capability-circle">
              <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=900&q=85"
                alt="Quản trị Mạng xã hội" loading="lazy">
            </div>
          </div>
        </a>

        <a href="{{ route('services') }}" class="capability-card" data-cursor="view">
          <div class="capability-card-left">
            <div class="capability-card-head">
              <span class="capability-num">04</span>
              <h3 class="capability-title">Sản xuất Sáng tạo</h3>
            </div>
            <div class="capability-card-body">
              <p class="capability-desc">
                Xưởng sản xuất nội bộ từ ý tưởng chủ đạo đến thực thi hoàn chỉnh: sản xuất phim quảng cáo, phim kỹ
                thuật số, hình ảnh chủ đạo chiến dịch, bộ ảnh thời trang và chuỗi video ngắn tốc độ cao.
              </p>
            </div>
          </div>
          <div class="capability-card-media">
            <div class="capability-circle">
              <img src="https://images.unsplash.com/photo-1554048612-b6a482bc67e5?auto=format&fit=crop&w=900&q=85"
                alt="Sản xuất Sáng tạo" loading="lazy">
            </div>
          </div>
        </a>

        <a href="{{ route('services') }}" class="capability-card" data-cursor="view">
          <div class="capability-card-left">
            <div class="capability-card-head">
              <span class="capability-num">05</span>
              <h3 class="capability-title">Đặt lịch Truyền thông &amp; Báo chí</h3>
            </div>
            <div class="capability-card-body">
              <p class="capability-desc">
                Hoạch định ngân sách truyền thông bài bản, kết nối báo chí chính thống, trang tin chuyên ngành và hệ
                thống bảng quảng cáo ngoài trời, màn hình kỹ thuật số trọng điểm toàn quốc.
              </p>
            </div>
          </div>
          <div class="capability-card-media">
            <div class="capability-circle">
              <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=900&q=85"
                alt="Đặt lịch Truyền thông và Báo chí" loading="lazy">
            </div>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- 5. Scroll-Direction Kinetic Marquee -->
  <section class="ticker-band" aria-label="Dải từ khóa năng lực Bee Agency">
    <div class="kinetic-marquee">
      <div class="marquee-track">
        <div class="marquee-group">
          <span class="ticker-word">Chiến lược</span>
          <span class="ticker-dot" aria-hidden="true"></span>
          <span class="ticker-word">Sáng tạo</span>
          <span class="ticker-dot" aria-hidden="true"></span>
          <span class="ticker-word">Hiệu suất</span>
          <span class="ticker-dot" aria-hidden="true"></span>
          <span class="ticker-word">Thương hiệu</span>
          <span class="ticker-dot" aria-hidden="true"></span>
          <span class="ticker-word">Truyền thông</span>
          <span class="ticker-dot" aria-hidden="true"></span>
        </div>
      </div>
    </div>
  </section>

  <!-- 6. Latest News & Insights (3 Articles) -->
  <section class="section-pad">
    <div class="editorial-container">
      <div class="section-header-row" data-reveal>
        <div>
          <h2 class="eyebrow mb-0">Góc nhìn &amp; Phân tích</h2>
        </div>
        <a href="{{ route('news') }}" class="btn-editorial btn-editorial--outline" data-magnetic>
          Xem tất cả bài viết
          <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
        </a>
      </div>

      <div class="row g-4">
        <div class="col-lg-4 col-md-6" data-reveal>
          <article class="news-preview-card" data-article-id="attention-economics-2026" data-cursor="explore">
            <div class="news-preview-img-wrap curtain-reveal">
              <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1000&q=80"
                alt="Attention Economics 2026" loading="lazy">
            </div>
            <div class="news-preview-meta">
              <span>28 Tháng 11, 2026</span>
            </div>
            <h3 class="news-preview-title">Kinh tế học sự chú ý: Vì sao lượt hiển thị không còn là thước đo vàng?</h3>
            <p class="news-preview-excerpt">Chất lượng sự chú ý thực sự đang định hình lại cách các thương hiệu phân
              bổ ngân sách truyền thông.</p>
          </article>
        </div>

        <div class="col-lg-4 col-md-6" data-reveal data-reveal-delay="1">
          <article class="news-preview-card" data-article-id="editorial-brand-identity" data-cursor="explore">
            <div class="news-preview-img-wrap curtain-reveal">
              <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1000&q=80"
                alt="Editorial Brand Identity Case Breakdown" loading="lazy">
            </div>
            <div class="news-preview-meta">
              <span>19 Tháng 11, 2026</span>
            </div>
            <h3 class="news-preview-title">Giải mã chiến dịch Solara Botanics: Khi tối giản trở thành lợi thế cạnh
              tranh</h3>
            <p class="news-preview-excerpt">Cách tinh giản yếu tố thị giác giúp tăng gấp đôi thời gian tương tác trên
              trang sản phẩm.</p>
          </article>
        </div>

        <div class="col-lg-4 col-md-12" data-reveal data-reveal-delay="2">
          <article class="news-preview-card" data-article-id="bee-agency-studio-expansion" data-cursor="explore">
            <div class="news-preview-img-wrap curtain-reveal">
              <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1000&q=80"
                alt="Bee Agency Creative Studio Expansion" loading="lazy">
            </div>
            <div class="news-preview-meta">
              <span>11 Tháng 11, 2026</span>
            </div>
            <h3 class="news-preview-title">Bee Agency mở rộng Studio sáng tạo tích hợp dữ liệu tại TP. Hồ Chí Minh</h3>
            <p class="news-preview-excerpt">Kết nối trực tiếp đội ngũ Chiến lược, Sản xuất và Quảng cáo hiệu suất dưới
              một mái nhà.</p>
          </article>
        </div>
      </div>
    </div>
  </section>
@endsection

