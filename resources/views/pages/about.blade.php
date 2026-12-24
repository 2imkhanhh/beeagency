@php
  use App\Services\SiteContentService;
  $sec = $page?->sections ?? [];
@endphp
@extends('layouts.app')

@section('title', $page?->seo_title ?: 'Về chúng tôi — Bee Agency')
@section('meta_description', $page?->seo_description ?: 'Câu chuyện thương hiệu, triết lý làm nghề, đội ngũ lãnh đạo và đối tác đồng hành cùng Bee Agency.')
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
            @include('partials.hero-lines', ['lines' => $page?->hero_lines ?? [], 'accentClass' => 'hero-headline-accent'])
          </h1>
          <p class="page-hero-desc" data-reveal>{{ $page?->hero_description }}</p>
        </div>

        <div class="about-hero-media-wrap">
          <div class="about-story-media curtain-reveal parallax-frame" data-reveal>
            <img src="{{ SiteContentService::resolveImageUrl($page?->hero_image) }}"
              alt="{{ $page?->hero_image_alt ?: 'Đội ngũ Bee Agency' }}" data-parallax loading="lazy">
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
          <span class="eyebrow">{{ $sec['philosophy_eyebrow'] ?? 'Triết lý vận hành' }}</span>
        </div>
        <div class="col-lg-8">
          <p class="manifesto-scrub">
            {!! SiteContentService::formatHighlightMarkup($sec['philosophy_text'] ?? '', 'mark', 'manifesto-highlight') !!}
          </p>
        </div>
      </div>

      <div class="values-grid">
        @foreach($coreValues as $idx => $value)
          <article class="value-card" data-reveal @if($idx > 0) data-reveal-delay="{{ $idx }}" @endif>
            <span class="value-number">{{ $value->number_label }}</span>
            <div>
              <h2 class="value-title">{{ $value->title }}</h2>
              <p class="value-desc">{{ $value->description }}</p>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- 3. Leadership Team -->
  <section class="section-pad">
    <div class="editorial-container">
      <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-5" data-reveal>
        <div>
          <span class="eyebrow">{{ $sec['team_eyebrow'] ?? 'Ban điều hành' }}</span>
        </div>
      </div>

      <div class="team-grid">
        @foreach($teamMembers as $idx => $member)
          <article class="team-card" data-reveal @if($idx > 0) data-reveal-delay="{{ $idx }}" @endif>
            <div class="team-photo-wrap curtain-reveal">
              <img src="{{ SiteContentService::resolveImageUrl($member->photo) }}"
                alt="{{ $member->name }} - {{ $member->role }}" loading="lazy">
            </div>
            <h3 class="team-name">{{ $member->name }}</h3>
            <p class="team-role">{{ $member->role }}</p>
            <p class="team-bio">{{ $member->bio }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- 4. Client Partners Kinetic Marquee -->
  <section class="section-pad surface-warm border-top-subtle">
    <div class="editorial-container mb-5">
      <div data-reveal>
        <span class="eyebrow">{{ $sec['partners_eyebrow'] ?? 'Đối tác tin cậy' }}</span>
        <h2 class="section-title mt-3 mb-2">{{ $sec['partners_title'] ?? 'Đối tác & Thương hiệu đồng hành' }}</h2>
      </div>
    </div>

    <div class="kinetic-marquee">
      <div class="marquee-track">
        <div class="marquee-group">
          @foreach($partners as $partner)
            <span class="partner-logo-item">
              @if($partner->website_url)
                <a href="{{ $partner->website_url }}" target="_blank" rel="noopener noreferrer" title="{{ $partner->name }}">
                  <img src="{{ SiteContentService::resolveImageUrl($partner->logo) }}" alt="Logo {{ $partner->name }}" class="partner-logo-img" loading="lazy">
                </a>
              @else
                <img src="{{ SiteContentService::resolveImageUrl($partner->logo) }}" alt="Logo {{ $partner->name }}" class="partner-logo-img" loading="lazy">
              @endif
            </span>
          @endforeach
        </div>
      </div>
    </div>
  </section>
@endsection
