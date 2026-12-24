@php
  use App\Services\SiteContentService;
  $sec = $page?->sections ?? [];
@endphp
@extends('layouts.app')

@section('title', $page?->seo_title ?: 'Tuyển dụng - Bee Agency')
@section('meta_description', $page?->seo_description ?: 'Cơ hội nghề nghiệp, môi trường làm việc sáng tạo và văn hóa tăng trưởng cùng Bee Agency.')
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
            @include('partials.hero-lines', ['lines' => $page?->hero_lines ?? [], 'accentClass' => 'careers-headline-accent'])
          </h1>
          <p class="page-hero-desc" data-reveal>{{ $page?->hero_description }}</p>
        </div>

        <div class="careers-hero-media-wrap">
          <div class="careers-hero-media curtain-reveal parallax-frame" data-reveal>
            <img src="{{ SiteContentService::resolveImageUrl($page?->hero_image) }}"
              alt="{{ $page?->hero_image_alt ?: 'Buổi thảo luận sáng tạo tại Bee Agency' }}" data-parallax loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. Benefits & Work Environment -->
  <section class="section-pad surface-warm">
    <div class="editorial-container">
      <div class="mb-5" data-reveal>
        <span class="eyebrow">{{ $sec['benefits_eyebrow'] ?? 'Vì sao chọn Bee Agency' }}</span>
        <h2 class="section-title mt-3 mb-0">{{ $sec['benefits_title'] ?? 'Quyền lợi & Văn hóa làm việc' }}</h2>
      </div>

      <div class="benefits-grid">
        @foreach($benefits as $idx => $benefit)
          <article class="benefit-card" data-reveal @if($idx % 3 > 0) data-reveal-delay="{{ $idx % 3 }}" @endif>
            <span class="benefit-num">{{ $benefit->number_label }}</span>
            <div>
              <h3 class="benefit-title">{{ $benefit->title }}</h3>
              <p class="benefit-desc">{{ $benefit->description }}</p>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- 3. Open Positions List with Department Filter -->
  <section class="section-pad">
    <div class="editorial-container">
      <div class="mb-4" data-reveal>
        <h2 class="eyebrow mb-0">{{ $sec['jobs_eyebrow'] ?? 'Vị trí đang tuyển dụng' }}</h2>
      </div>

      <div class="careers-toolbar" data-reveal>
        <div class="filter-bar" data-filter-bar data-filter-target="jobsList">
          <button type="button" class="filter-btn is-active" data-filter="all">Tất cả phòng ban</button>
          @foreach($departments as $dept)
            <button type="button" class="filter-btn" data-filter="{{ $dept->slug }}">{{ $dept->name }}</button>
          @endforeach
        </div>
      </div>

      <div class="jobs-list" id="jobsList">
        @foreach($jobs as $idx => $job)
          <div class="job-row filter-item" data-category="{{ $job->department?->slug ?? '' }}" data-reveal @if($idx > 0) data-reveal-delay="{{ $idx }}" @endif>
            <div class="job-info">
              <h3 class="job-title">{{ $job->title }}</h3>
              <span class="job-level">{{ $job->meta_summary }}</span>
            </div>
            <div class="job-action">
              <button type="button" class="btn-editorial btn-editorial--primary btn-editorial--sm" data-magnetic
                data-apply-role="{{ $job->title }}"
                data-job-id="{{ $job->id }}">
                {{ $sec['apply_button_text'] ?? 'Ứng tuyển ngay' }}
                <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
              </button>
            </div>
          </div>
        @endforeach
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
          <h2 class="h4 fw-bold mb-0" id="applyModalLabel">{{ $sec['apply_modal_eyebrow'] ?? 'Biểu mẫu ứng tuyển' }}</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
        </div>
        <div class="modal-body">
          <form id="applyForm" action="{{ route('forms.application') }}" method="POST">
            <input type="hidden" id="applyJobId" name="job_posting_id" value="">
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label fw-semibold" for="applyRoleInput">Vị trí ứng tuyển</label>
                <input type="text" class="form-control" id="applyRoleInput" name="role_title" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" for="applyName">Họ và tên *</label>
                <input type="text" class="form-control" id="applyName" name="name" placeholder="Trần Gia Bảo" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" for="applyEmail">Email liên hệ *</label>
                <input type="email" class="form-control" id="applyEmail" name="email" placeholder="giabao@email.com" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" for="applyPhone">Số điện thoại *</label>
                <input type="tel" class="form-control" id="applyPhone" name="phone" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" for="applyCvFile">Tải lên CV / Hồ sơ năng lực (PDF, tối đa 10MB)</label>
                <input type="file" class="form-control" id="applyCvFile" name="cv_file" accept=".pdf,application/pdf">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" for="applyPortfolio">Hoặc đường dẫn Portfolio / CV (Drive, Behance, Notion)</label>
                <input type="url" class="form-control" id="applyPortfolio" name="portfolio_url" placeholder="https://...">
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold" for="applyMessage">Lời nhắn giới thiệu bản thân</label>
                <textarea class="form-control" id="applyMessage" name="message" rows="3"
                  placeholder="Chia sẻ ngắn gọn về dự án bạn tự hào nhất hoặc thời gian có thể bắt đầu công việc..."></textarea>
              </div>
              <div class="col-12">
                <div id="applyFeedback" class="form-feedback">
                  {{ $sec['apply_success_message'] ?? 'Hồ sơ của bạn đã được gửi thành công! Bộ phận Tuyển dụng của Bee Agency sẽ liên hệ hẹn trao đổi trong vòng 3 ngày làm việc.' }}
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
