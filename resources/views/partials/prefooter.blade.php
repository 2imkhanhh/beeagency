@php
  use App\Services\SiteContentService;
  $headline = $siteSettings['prefooter_headline'] ?? 'Cùng kiến tạo bước tiến mới cho [[thương hiệu của bạn]].';
  $ctaText = $siteSettings['prefooter_cta_text'] ?? 'Gửi yêu cầu cho chúng tôi';
@endphp
<section class="prefooter-cta">
  <div class="editorial-container">
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-4" data-reveal>
      <h2 class="footer-headline footer-headline--dark mb-0">
        {!! SiteContentService::formatHighlightMarkup($headline, 'span', '') !!}
      </h2>
      <button type="button" class="btn-editorial btn-editorial--primary" data-magnetic data-bs-toggle="modal"
        data-bs-target="#consultationModal">
        {{ $ctaText }}
        <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
      </button>
    </div>
  </div>
</section>
