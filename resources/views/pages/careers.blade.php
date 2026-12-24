@extends('layouts.app')

@section('title', 'Tuyển dụng - Bee Agency')
@section('meta_description', 'Cơ hội nghề nghiệp, môi trường làm việc sáng tạo và văn hóa tăng trưởng cùng Bee Agency.')
@section('body_class', 'page-careers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/careers.css') }}">
@endpush

@section('content')
  <!-- 1. Page Hero (Asymmetric Editorial Split) -->
  <section class="page-hero page-hero--glow careers-hero">
    <div class="editorial-container">
      <div class="careers-hero-grid">
        <div class="careers-hero-content">
          <h1 class="page-hero-title split-reveal" data-hero-reveal>
            <span class="split-line"><span class="split-line-inner">Nơi những bộ óc</span></span>
            <span class="split-line"><span class="split-line-inner">tò mò &amp; kỷ luật</span></span>
            <span class="split-line"><span class="split-line-inner">tạo nên <span class="careers-headline-accent">chuẩn mực mới.</span></span></span>
          </h1>
          <p class="page-hero-desc" data-reveal>
            Tại Bee Agency, chúng tôi trân trọng sự chủ động, thẳng thắn trong phản biện ý tưởng và tạo không gian để
            mỗi thành viên làm chủ dự án thực tế cùng các thương hiệu lớn.
          </p>
        </div>

        <div class="careers-hero-media-wrap">
          <div class="careers-hero-media curtain-reveal parallax-frame" data-reveal>
            <img src="https://images.unsplash.com/photo-1603201667230-bd139210db18?auto=format&fit=crop&w=1200&q=85"
              alt="Buổi thảo luận sáng tạo tại Bee Agency" data-parallax loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. Benefits & Work Environment -->
  <section class="section-pad surface-warm">
    <div class="editorial-container">
      <div class="mb-5" data-reveal>
        <span class="eyebrow">Vì sao chọn Bee Agency</span>
        <h2 class="section-title mt-3 mb-0">Quyền lợi &amp; Văn hóa làm việc</h2>
      </div>

      <div class="benefits-grid">
        <article class="benefit-card" data-reveal>
          <span class="benefit-num">01</span>
          <div>
            <h3 class="benefit-title">Làm việc kết hợp linh hoạt</h3>
            <p class="benefit-desc">Chủ động kết hợp làm việc tại văn phòng trung tâm và làm việc từ xa 2 ngày/tuần để
              tối ưu sự tập trung sáng tạo.</p>
          </div>
        </article>

        <article class="benefit-card" data-reveal data-reveal-delay="1">
          <span class="benefit-num">02</span>
          <div>
            <h3 class="benefit-title">Ngân sách học tập hàng năm</h3>
            <p class="benefit-desc">Tài trợ 100% chi phí khóa học chuyên môn, chứng chỉ Meta/Google và sách tham khảo
              cho mọi thành viên.</p>
          </div>
        </article>

        <article class="benefit-card" data-reveal data-reveal-delay="2">
          <span class="benefit-num">03</span>
          <div>
            <h3 class="benefit-title">Thưởng theo hiệu suất dự án</h3>
            <p class="benefit-desc">Lộ trình đánh giá minh bạch 6 tháng/lần cùng chính sách chia sẻ thưởng hiệu quả
              chiến dịch rõ ràng.</p>
          </div>
        </article>

        <article class="benefit-card" data-reveal>
          <span class="benefit-num">04</span>
          <div>
            <h3 class="benefit-title">Bảo hiểm sức khỏe cao cấp</h3>
            <p class="benefit-desc">Gói bảo hiểm chăm sóc sức khỏe toàn diện, khám tổng quát định kỳ và nghỉ phép sinh
              nhật có lương.</p>
          </div>
        </article>

        <article class="benefit-card" data-reveal data-reveal-delay="1">
          <span class="benefit-num">05</span>
          <div>
            <h3 class="benefit-title">Thiết bị &amp; Xưởng sáng tạo hiện đại</h3>
            <p class="benefit-desc">Trang bị máy tính / màn hình đồ họa chuẩn màu, tài khoản công cụ thiết kế, dữ liệu
              và trí tuệ nhân tạo bản quyền.</p>
          </div>
        </article>

        <article class="benefit-card" data-reveal data-reveal-delay="2">
          <span class="benefit-num">06</span>
          <div>
            <h3 class="benefit-title">Không gian mở, tôn trọng ý kiến</h3>
            <p class="benefit-desc">Văn hóa phẳng không rào cản cấp bậc: ý tưởng tốt nhất luôn được lắng nghe bất kể
              thâm niên.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- 3. Open Positions List with Department Filter -->
  <section class="section-pad">
    <div class="editorial-container">
      <div class="mb-4" data-reveal>
        <h2 class="eyebrow mb-0">Vị trí đang tuyển dụng</h2>
      </div>

      <div class="careers-toolbar" data-reveal>
        <div class="filter-bar" data-filter-bar data-filter-target="jobsList">
          <button type="button" class="filter-btn is-active" data-filter="all">Tất cả phòng ban</button>
          <button type="button" class="filter-btn" data-filter="strategy">Chiến lược &amp; Quản trị</button>
          <button type="button" class="filter-btn" data-filter="creative">Sáng tạo &amp; Thiết kế</button>
          <button type="button" class="filter-btn" data-filter="performance">Hiệu suất &amp; Truyền thông</button>
          <button type="button" class="filter-btn" data-filter="production">Sản xuất Nội dung</button>
        </div>
      </div>

      <div class="jobs-list" id="jobsList">
        <div class="job-row filter-item" data-category="strategy" data-reveal>
          <div class="job-info">
            <h3 class="job-title">Trưởng phòng Chiến lược Thương hiệu</h3>
            <span class="job-level">3+ năm kinh nghiệm • Toàn thời gian / Kết hợp • TP. Hồ Chí Minh</span>
          </div>
          <div class="job-action">
            <button type="button" class="btn-editorial btn-editorial--primary btn-editorial--sm" data-magnetic
              data-apply-role="Trưởng phòng Chiến lược Thương hiệu">
              Ứng tuyển ngay
              <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
            </button>
          </div>
        </div>

        <div class="job-row filter-item" data-category="creative" data-reveal data-reveal-delay="1">
          <div class="job-info">
            <h3 class="job-title">Giám đốc Nghệ thuật (Thiết kế Biên tập &amp; Nhận diện Thương hiệu)</h3>
            <span class="job-level">3+ năm kinh nghiệm • Toàn thời gian • TP. Hồ Chí Minh</span>
          </div>
          <div class="job-action">
            <button type="button" class="btn-editorial btn-editorial--primary btn-editorial--sm" data-magnetic
              data-apply-role="Giám đốc Nghệ thuật (Thiết kế Biên tập &amp; Nhận diện Thương hiệu)">
              Ứng tuyển ngay
              <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
            </button>
          </div>
        </div>

        <div class="job-row filter-item" data-category="performance" data-reveal data-reveal-delay="2">
          <div class="job-info">
            <h3 class="job-title">Chuyên viên Quảng cáo Hiệu suất</h3>
            <span class="job-level">2+ năm kinh nghiệm • Toàn thời gian / Kết hợp • TP. Hồ Chí Minh</span>
          </div>
          <div class="job-action">
            <button type="button" class="btn-editorial btn-editorial--primary btn-editorial--sm" data-magnetic
              data-apply-role="Chuyên viên Quảng cáo Hiệu suất">
              Ứng tuyển ngay
              <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
            </button>
          </div>
        </div>

        <div class="job-row filter-item" data-category="creative" data-reveal data-reveal-delay="3">
          <div class="job-info">
            <h3 class="job-title">Chuyên viên Biên tập &amp; Chiến lược Nội dung Cấp cao</h3>
            <span class="job-level">2–4 năm kinh nghiệm • Toàn thời gian / Kết hợp • TP. Hồ Chí Minh</span>
          </div>
          <div class="job-action">
            <button type="button" class="btn-editorial btn-editorial--primary btn-editorial--sm" data-magnetic
              data-apply-role="Chuyên viên Biên tập &amp; Chiến lược Nội dung Cấp cao">
              Ứng tuyển ngay
              <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
            </button>
          </div>
        </div>

        <div class="job-row filter-item" data-category="production" data-reveal data-reveal-delay="4">
          <div class="job-info">
            <h3 class="job-title">Nhà sản xuất &amp; Dựng phim Video Ngắn</h3>
            <span class="job-level">1–3 năm kinh nghiệm • Toàn thời gian • TP. Hồ Chí Minh</span>
          </div>
          <div class="job-action">
            <button type="button" class="btn-editorial btn-editorial--primary btn-editorial--sm" data-magnetic
              data-apply-role="Nhà sản xuất &amp; Dựng phim Video Ngắn">
              Ứng tuyển ngay
              <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
            </button>
          </div>
        </div>

        <div class="job-row filter-item" data-category="strategy" data-reveal data-reveal-delay="5">
          <div class="job-info">
            <h3 class="job-title">Chuyên viên Điều phối Dự án Khách hàng</h3>
            <span class="job-level">1–2 năm kinh nghiệm • Toàn thời gian • TP. Hồ Chí Minh</span>
          </div>
          <div class="job-action">
            <button type="button" class="btn-editorial btn-editorial--primary btn-editorial--sm" data-magnetic
              data-apply-role="Chuyên viên Điều phối Dự án Khách hàng">
              Ứng tuyển ngay
              <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('modals')
  <!-- Job Application Modal -->
  <div class="modal fade editorial-modal" id="applyModal" tabindex="-1" aria-labelledby="applyModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <div>
            <span class="eyebrow">Biểu mẫu ứng tuyển</span>
            <h2 class="h4 fw-bold mt-2 mb-0" id="applyModalLabel">Ứng tuyển vị trí: <span id="applyRoleTitle">Vị
                trí</span></h2>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
        </div>
        <div class="modal-body">
          <form id="applyForm">
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label fw-semibold" for="applyRoleInput">Vị trí ứng tuyển</label>
                <input type="text" class="form-control" id="applyRoleInput" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" for="applyName">Họ và tên *</label>
                <input type="text" class="form-control" id="applyName" placeholder="Trần Gia Bảo" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" for="applyEmail">Email liên hệ *</label>
                <input type="email" class="form-control" id="applyEmail" placeholder="giabao@email.com" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" for="applyPhone">Số điện thoại *</label>
                <input type="tel" class="form-control" id="applyPhone" placeholder="090x xxx xxx" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" for="applyPortfolio">Đường dẫn Hồ sơ năng lực / CV (Google Drive,
                  Behance, Notion) *</label>
                <input type="url" class="form-control" id="applyPortfolio" placeholder="https://..." required>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold" for="applyMessage">Lời nhắn giới thiệu bản thân</label>
                <textarea class="form-control" id="applyMessage" rows="3"
                  placeholder="Chia sẻ ngắn gọn về dự án bạn tự hào nhất hoặc thời gian có thể bắt đầu công việc..."></textarea>
              </div>
              <div class="col-12">
                <div id="applyFeedback" class="form-feedback">
                  Hồ sơ của bạn đã được gửi thành công! Bộ phận Tuyển dụng của Bee Agency sẽ liên hệ hẹn trao
                  đổi trong vòng 3 ngày làm việc.
                </div>
              </div>
              <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                <button type="button" class="btn-editorial btn-editorial--outline btn-editorial--sm"
                  data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="btn-editorial btn-editorial--primary btn-editorial--sm" data-magnetic>
                  Gửi hồ sơ ứng tuyển
                  <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endpush

