@extends('layouts.app')

@section('title', 'Dịch vụ - Bee Agency')
@section('meta_description', 'Hệ sinh thái giải pháp tiếp thị toàn diện: Chiến lược Thương hiệu, Quảng cáo Hiệu suất, Mạng xã hội, Sản xuất Sáng tạo và Truyền thông.')
@section('body_class', 'page-services')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/services.css') }}">
@endpush

@section('content')
  <!-- 1. Page Hero (Asymmetric Editorial Split) -->
  <section class="page-hero page-hero--glow services-hero">
    <div class="editorial-container">
      <div class="services-hero-grid">
        <div class="services-hero-content">
          <h1 class="page-hero-title split-reveal" data-hero-reveal>
            <span class="split-line"><span class="split-line-inner">Giải pháp tích hợp</span></span>
            <span class="split-line"><span class="split-line-inner">từ định vị đến</span></span>
            <span class="split-line"><span class="split-line-inner"><span class="services-headline-accent">tăng trưởng doanh thu.</span></span></span>
          </h1>
          <p class="page-hero-desc" data-reveal>
            Mỗi doanh nghiệp có một điểm nghẽn tăng trưởng khác nhau. Bee Agency thiết kế các gói giải pháp may đo kết
            nối chặt chẽ giữa chiến lược dài hạn và hiệu suất chuyển đổi hàng ngày.
          </p>
        </div>

        <div class="services-hero-media-wrap">
          <div class="services-hero-media curtain-reveal parallax-frame" data-reveal>
            <img src="https://images.unsplash.com/photo-1542744173-05336fcc7ad4?auto=format&fit=crop&w=1200&q=85"
              alt="Đội ngũ Bee Agency hoạch định giải pháp tiếp thị tích hợp" data-parallax loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. Core Services Split Accordion -->
  <section class="section-pad services-list-section">
    <div class="editorial-container">
      <div class="services-split-grid">
        <aside class="services-sticky-aside" data-reveal>
          <h2 class="eyebrow mb-0">Năng lực cốt lõi</h2>
        </aside>

        <div class="services-accordion">
          <!-- Service 01 -->
          <div class="service-item" data-reveal>
            <button type="button" class="service-trigger" aria-expanded="false">
              <span class="service-index">01</span>
              <span class="service-name">Chiến lược &amp; Nhận diện Thương hiệu</span>
              <span class="service-toggle-icon" aria-hidden="true">+</span>
            </button>
            <div class="service-panel">
              <div class="service-panel-inner">
                <div class="service-panel-content">
                  <div class="service-panel-text">
                    <p class="service-panel-desc">
                      Xây dựng nền móng thương hiệu khác biệt từ nghiên cứu thị trường, chân dung khách hàng, định vị
                      chiến lược đến hệ thống nhận diện thị giác đồng nhất trên mọi điểm chạm.
                    </p>
                  </div>
                  <div class="service-panel-thumb">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=900&q=80"
                      alt="Chiến lược & Nhận diện Thương hiệu" loading="lazy">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Service 02 -->
          <div class="service-item" data-reveal data-reveal-delay="1">
            <button type="button" class="service-trigger" aria-expanded="false">
              <span class="service-index">02</span>
              <span class="service-name">Quảng cáo Hiệu suất</span>
              <span class="service-toggle-icon" aria-hidden="true">+</span>
            </button>
            <div class="service-panel">
              <div class="service-panel-inner">
                <div class="service-panel-content">
                  <div class="service-panel-text">
                    <p class="service-panel-desc">
                      Thiết lập và tối ưu phễu chuyển đổi đa kênh (Meta, Google Tìm kiếm/Mua sắm, TikTok Ads, sàn
                      thương mại điện tử) dựa trên dữ liệu thực tế, tập trung giảm chi phí thu hút khách hàng và nâng
                      cao tỷ suất hoàn vốn bền vững.
                    </p>
                  </div>
                  <div class="service-panel-thumb">
                    <img src="https://images.unsplash.com/photo-1542744173-05336fcc7ad4?auto=format&fit=crop&w=900&q=80"
                      alt="Quảng cáo Hiệu suất" loading="lazy">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Service 03 -->
          <div class="service-item" data-reveal data-reveal-delay="2">
            <button type="button" class="service-trigger" aria-expanded="false">
              <span class="service-index">03</span>
              <span class="service-name">Quản trị Mạng xã hội</span>
              <span class="service-toggle-icon" aria-hidden="true">+</span>
            </button>
            <div class="service-panel">
              <div class="service-panel-inner">
                <div class="service-panel-content">
                  <div class="service-panel-text">
                    <p class="service-panel-desc">
                      Quản trị hệ sinh thái kênh Facebook, Instagram, TikTok và LinkedIn theo giọng văn riêng của
                      thương hiệu. Kết hợp chuỗi nội dung video ngắn và chiến lược hợp tác người ảnh hưởng tự nhiên.
                    </p>
                  </div>
                  <div class="service-panel-thumb">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=900&q=80"
                      alt="Quản trị Mạng xã hội" loading="lazy">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Service 04 -->
          <div class="service-item" data-reveal data-reveal-delay="3">
            <button type="button" class="service-trigger" aria-expanded="false">
              <span class="service-index">04</span>
              <span class="service-name">Sản xuất Sáng tạo</span>
              <span class="service-toggle-icon" aria-hidden="true">+</span>
            </button>
            <div class="service-panel">
              <div class="service-panel-inner">
                <div class="service-panel-content">
                  <div class="service-panel-text">
                    <p class="service-panel-desc">
                      Từ ý tưởng chủ đạo đến thực thi hoàn chỉnh: sản xuất phim quảng cáo, phim thương hiệu, bộ ảnh
                      thời trang sản phẩm, hình ảnh chủ đạo chiến dịch và nội dung video ngắn tốc độ cao.
                    </p>
                  </div>
                  <div class="service-panel-thumb">
                    <img src="https://images.unsplash.com/photo-1554048612-b6a482bc67e5?auto=format&fit=crop&w=900&q=80"
                      alt="Sản xuất Sáng tạo" loading="lazy">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Service 05 -->
          <div class="service-item" data-reveal data-reveal-delay="4">
            <button type="button" class="service-trigger" aria-expanded="false">
              <span class="service-index">05</span>
              <span class="service-name">Hoạch định Truyền thông &amp; PR</span>
              <span class="service-toggle-icon" aria-hidden="true">+</span>
            </button>
            <div class="service-panel">
              <div class="service-panel-inner">
                <div class="service-panel-content">
                  <div class="service-panel-text">
                    <p class="service-panel-desc">
                      Hoạch định và tối ưu chi phí mua quảng cáo trên hệ thống báo chí chính thống, trang tin chuyên
                      ngành, màn hình quảng cáo ngoài trời trọng điểm và các nền tảng giải trí.
                    </p>
                  </div>
                  <div class="service-panel-thumb">
                    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=900&q=80"
                      alt="Hoạch định Truyền thông & PR" loading="lazy">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. 4-Step Working Process -->
  <section class="section-pad surface-warm">
    <div class="editorial-container">
      <div class="process-header" data-reveal>
        <div>
          <span class="eyebrow">Quy trình làm việc</span>
          <h2 class="section-title mt-3 mb-0">Quy trình hợp tác 4 bước tinh gọn</h2>
        </div>
      </div>
      <div class="process-grid">
        <article class="process-card" data-reveal>
          <div class="process-card-top">
            <span class="process-step-num">01</span>
            <span class="process-step-line" aria-hidden="true"></span>
          </div>
          <div>
            <h3 class="process-step-title">Khám phá &amp; Kiểm toán</h3>
            <p class="process-step-desc">Kiểm toán dữ liệu hiện tại, phân tích đối thủ, phỏng vấn đội ngũ nội bộ và
              tìm ra điểm đòn bẩy tăng trưởng.</p>
          </div>
        </article>

        <article class="process-card" data-reveal data-reveal-delay="1">
          <div class="process-card-top">
            <span class="process-step-num">02</span>
            <span class="process-step-line" aria-hidden="true"></span>
          </div>
          <div>
            <h3 class="process-step-title">Hoạch định Chiến lược</h3>
            <p class="process-step-desc">Xây dựng lộ trình mục tiêu, thông điệp chủ đạo, cấu trúc kênh phân phối và
              kịch bản ngân sách theo từng giai đoạn.</p>
          </div>
        </article>

        <article class="process-card" data-reveal data-reveal-delay="2">
          <div class="process-card-top">
            <span class="process-step-num">03</span>
            <span class="process-step-line" aria-hidden="true"></span>
          </div>
          <div>
            <h3 class="process-step-title">Sản xuất &amp; Thực thi</h3>
            <p class="process-step-desc">Sản xuất tài nguyên sáng tạo, thiết lập hệ thống đo lường và đồng loạt kích
              hoạt chiến dịch trên các nền tảng mục tiêu.</p>
          </div>
        </article>

        <article class="process-card" data-reveal data-reveal-delay="3">
          <div class="process-card-top">
            <span class="process-step-num">04</span>
            <span class="process-step-line" aria-hidden="true"></span>
          </div>
          <div>
            <h3 class="process-step-title">Tối ưu hóa Liên tục</h3>
            <p class="process-step-desc">Theo dõi chỉ số hàng ngày, thử nghiệm thông điệp liên tục và báo cáo minh
              bạch giúp tối đa hóa lợi nhuận thực tế.</p>
          </div>
        </article>
      </div>
    </div>
  </section>
@endsection

