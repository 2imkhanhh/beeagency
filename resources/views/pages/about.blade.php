@extends('layouts.app')

@section('title', 'Về chúng tôi — Bee Agency')
@section('meta_description', 'Câu chuyện thương hiệu, triết lý làm nghề, đội ngũ lãnh đạo và đối tác đồng hành cùng Bee Agency.')
@section('body_class', 'page-about')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush

@section('content')
  <!-- 1. Brand Story Hero (Asymmetric Editorial Split) -->
  <section class="page-hero page-hero--glow about-hero">
    <div class="editorial-container">
      <div class="about-hero-grid">
        <div class="about-hero-content">
          <h1 class="page-hero-title split-reveal" data-hero-reveal>
            <span class="split-line"><span class="split-line-inner">Tư duy tổ ong:</span></span>
            <span class="split-line"><span class="split-line-inner">Kỷ luật, linh hoạt</span></span>
            <span class="split-line"><span class="split-line-inner">và giàu tính kết nối.</span></span>
          </h1>
          <p class="page-hero-desc" data-reveal>
            Ra đời từ niềm tin rằng sự sáng tạo xuất sắc chỉ thực sự có giá trị khi tạo ra tăng trưởng đo đếm được,
            Bee Agency quy tụ những chiến lược gia, giám đốc sáng tạo và chuyên gia dữ liệu cùng chung khát vọng
            nâng chuẩn ngành Tiếp thị Việt.
          </p>
        </div>

        <div class="about-hero-media-wrap">
          <div class="about-story-media curtain-reveal parallax-frame" data-reveal>
            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=85"
              alt="Đội ngũ Bee Agency thảo luận chiến lược tại studio" data-parallax loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. Manifesto Scrub & Core Values (01, 02, 03) -->
  <section class="section-pad surface-warm border-bottom-subtle">
    <div class="editorial-container">
      <div class="row g-5 mb-5">
        <div class="col-lg-4">
          <span class="eyebrow">Triết lý vận hành</span>
        </div>
        <div class="col-lg-8">
          <p class="manifesto-scrub">
            Chúng tôi coi mỗi thương hiệu là một hệ sinh thái sống. Khi <mark class="manifesto-highlight">thấu hiểu
              văn
              hóa</mark> gặp gỡ <mark class="manifesto-highlight">thẩm mỹ tinh gọn</mark> và hệ thống <mark
              class="manifesto-highlight">phân phối chính xác</mark>, tăng trưởng là kết quả tất yếu.
          </p>
        </div>
      </div>

      <div class="values-grid">
        <article class="value-card" data-reveal>
          <span class="value-number">01</span>
          <div>
            <h2 class="value-title">Tầm nhìn &amp; Sứ mệnh</h2>
            <p class="value-desc">
              Trở thành đối tác tăng trưởng chiến lược đáng tin cậy nhất cho các thương hiệu tham vọng tại Việt Nam và
              Đông Nam Á, nơi sáng tạo và hiệu suất luôn song hành.
            </p>
          </div>
        </article>

        <article class="value-card" data-reveal data-reveal-delay="1">
          <span class="value-number">02</span>
          <div>
            <h2 class="value-title">Thẩm mỹ có chủ đích</h2>
            <p class="value-desc">
              Mỗi đường nét thiết kế, câu chữ hay khung hình đều phục vụ một mục tiêu nhận thức rõ ràng: giúp thương
              hiệu nổi bật giữa nhiễu loạn thông tin.
            </p>
          </div>
        </article>

        <article class="value-card" data-reveal data-reveal-delay="2">
          <span class="value-number">03</span>
          <div>
            <h2 class="value-title">Minh bạch dữ liệu</h2>
            <p class="value-desc">
              Mọi chiến dịch đều vận hành trên bảng điều khiển số liệu thực tế. Chúng tôi chịu trách nhiệm đến cùng
              với từng đồng ngân sách khách hàng tin tưởng giao phó.
            </p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- 3. Leadership Team -->
  <section class="section-pad">
    <div class="editorial-container">
      <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-5" data-reveal>
        <div>
          <span class="eyebrow">Ban điều hành</span>
        </div>
      </div>

      <div class="team-grid">
        <article class="team-card" data-reveal>
          <div class="team-photo-wrap curtain-reveal">
            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=900&q=85"
              alt="Minh Thư Nguyễn - Giám đốc Điều hành" loading="lazy">
          </div>
          <h3 class="team-name">Minh Thư Nguyễn</h3>
          <p class="team-role">Giám đốc Điều hành &amp; Nhà sáng lập</p>
          <p class="team-bio">11 năm kinh nghiệm hoạch định chiến lược tăng trưởng cho các tập đoàn hàng tiêu dùng và
            thương hiệu bán lẻ trực tiếp.</p>
        </article>

        <article class="team-card" data-reveal data-reveal-delay="1">
          <div class="team-photo-wrap curtain-reveal">
            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=900&q=85"
              alt="Hoàng Nam Trần - Giám đốc Sáng tạo" loading="lazy">
          </div>
          <h3 class="team-name">Hoàng Nam Trần</h3>
          <p class="team-role">Giám đốc Sáng tạo Điều hành</p>
          <p class="team-bio">Chủ nhân nhiều giải thưởng thiết kế và chiến dịch tích hợp, dẫn dắt ngôn ngữ thị giác
            tối giản của Bee Agency.</p>
        </article>

        <article class="team-card" data-reveal data-reveal-delay="2">
          <div class="team-photo-wrap curtain-reveal">
            <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=900&q=85"
              alt="Khánh Linh Phạm - Trưởng bộ phận Hiệu suất" loading="lazy">
          </div>
          <h3 class="team-name">Khánh Linh Phạm</h3>
          <p class="team-role">Trưởng bộ phận Hiệu suất &amp; Truyền thông</p>
          <p class="team-bio">Chuyên gia tối ưu phễu chuyển đổi và phân bổ ngân sách đa kênh với hơn 120 tỷ đồng đã
            vận hành.</p>
        </article>

        <article class="team-card" data-reveal data-reveal-delay="3">
          <div class="team-photo-wrap curtain-reveal">
            <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=900&q=85"
              alt="Đức Anh Lê - Trưởng bộ phận Sản xuất" loading="lazy">
          </div>
          <h3 class="team-name">Đức Anh Lê</h3>
          <p class="team-role">Trưởng bộ phận Sản xuất Sáng tạo</p>
          <p class="team-bio">Đạo diễn hình ảnh đứng sau các phim thương hiệu, bộ ảnh thời trang và phòng lab sản xuất
            nội dung tốc độ cao.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- 4. Client Partners Kinetic Marquee -->
  <section class="section-pad surface-warm border-top-subtle">
    <div class="editorial-container mb-5">
      <div data-reveal>
        <span class="eyebrow">Đối tác tin cậy</span>
        <h2 class="section-title mt-3 mb-2">Đối tác &amp; Thương hiệu đồng hành</h2>
      </div>
    </div>

    <div class="kinetic-marquee">
      <div class="marquee-track">
        <div class="marquee-group">
          <span class="partner-logo-item"><img src="{{ asset('assets/images/partners/solara.svg') }}" alt="Logo Solara Botanics" class="partner-logo-img" loading="lazy"></span>
          <span class="partner-logo-item"><img src="{{ asset('assets/images/partners/kinetix.svg') }}" alt="Logo Kinetix Pay" class="partner-logo-img" loading="lazy"></span>
          <span class="partner-logo-item"><img src="{{ asset('assets/images/partners/aura.svg') }}" alt="Logo Aura Roastery" class="partner-logo-img" loading="lazy"></span>
          <span class="partner-logo-item"><img src="{{ asset('assets/images/partners/velo.svg') }}" alt="Logo Velo Mobility" class="partner-logo-img" loading="lazy"></span>
          <span class="partner-logo-item"><img src="{{ asset('assets/images/partners/moda.svg') }}" alt="Logo Moda Living" class="partner-logo-img" loading="lazy"></span>
          <span class="partner-logo-item"><img src="{{ asset('assets/images/partners/pulse.svg') }}" alt="Logo Pulse Workspace" class="partner-logo-img" loading="lazy"></span>
          <span class="partner-logo-item"><img src="{{ asset('assets/images/partners/veritas.svg') }}" alt="Logo Veritas Audio" class="partner-logo-img" loading="lazy"></span>
        </div>
      </div>
    </div>
  </section>
@endsection

