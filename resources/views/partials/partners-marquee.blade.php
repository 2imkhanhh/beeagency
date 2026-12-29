@php
  use App\Services\SiteContentService;
@endphp
<section class="{{ $sectionClass ?? 'section-pad surface-warm border-top-subtle' }}">
  <div class="editorial-container mb-5">
    <div data-reveal>
      <span class="eyebrow">{{ $eyebrow }}</span>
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

