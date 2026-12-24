@php
  use App\Services\SiteContentService;
  $sec = $page?->sections ?? [];
@endphp
@extends('layouts.app')

@section('title', $page?->seo_title ?: 'Dịch vụ - Bee Agency')
@section('meta_description', $page?->seo_description ?: 'Hệ sinh thái giải pháp tiếp thị toàn diện: Chiến lược Thương hiệu, Quảng cáo Hiệu suất, Mạng xã hội, Sản xuất Sáng tạo và Truyền thông.')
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
            @include('partials.hero-lines', ['lines' => $page?->hero_lines ?? [], 'accentClass' => 'services-headline-accent'])
          </h1>
          <p class="page-hero-desc" data-reveal>{{ $page?->hero_description }}</p>
        </div>

        <div class="services-hero-media-wrap">
          <div class="services-hero-media curtain-reveal parallax-frame" data-reveal>
            <img src="{{ SiteContentService::resolveImageUrl($page?->hero_image) }}"
              alt="{{ $page?->hero_image_alt ?: 'Đội ngũ Bee Agency hoạch định giải pháp tiếp thị tích hợp' }}" data-parallax loading="lazy">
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
          <h2 class="eyebrow mb-0">{{ $sec['services_eyebrow'] ?? 'Năng lực cốt lõi' }}</h2>
        </aside>

        <div class="services-accordion">
          @foreach($services as $idx => $service)
            <div class="service-item" data-reveal @if($idx > 0) data-reveal-delay="{{ $idx }}" @endif>
              <button type="button" class="service-trigger" aria-expanded="false">
                <span class="service-index">{{ $service->number_label }}</span>
                <span class="service-name">{{ $service->title }}</span>
                <span class="service-toggle-icon" aria-hidden="true">+</span>
              </button>
              <div class="service-panel">
                <div class="service-panel-inner">
                  <div class="service-panel-content">
                    <div class="service-panel-text">
                      <p class="service-panel-desc">{{ $service->description }}</p>
                    </div>
                    <div class="service-panel-thumb">
                      <img src="{{ SiteContentService::resolveImageUrl($service->image) }}"
                        alt="{{ $service->title }}" loading="lazy">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <!-- 3. 4-Step Working Process -->
  <section class="section-pad surface-warm">
    <div class="editorial-container">
      <div class="process-header" data-reveal>
        <div>
          <span class="eyebrow">{{ $sec['process_eyebrow'] ?? 'Quy trình làm việc' }}</span>
          <h2 class="section-title mt-3 mb-0">{{ $sec['process_title'] ?? 'Quy trình hợp tác 4 bước tinh gọn' }}</h2>
        </div>
      </div>
      <div class="process-grid">
        @foreach($processSteps as $idx => $step)
          <article class="process-card" data-reveal @if($idx > 0) data-reveal-delay="{{ $idx }}" @endif>
            <div class="process-card-top">
              <span class="process-step-num">{{ $step->step_number }}</span>
              <span class="process-step-line" aria-hidden="true"></span>
            </div>
            <div>
              <h3 class="process-step-title">{{ $step->title }}</h3>
              <p class="process-step-desc">{{ $step->description }}</p>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>
@endsection
