@php
  use App\Services\SiteContentService;
  $brandMain = $siteSettings['brand_main'] ?? 'Bee';
  $brandAccent = $siteSettings['brand_accent'] ?? 'Agency';
  $logoUrl = SiteContentService::resolveImageUrl($siteSettings['site_logo'] ?? '/assets/images/logo.jpg');
  $footerDesc = $siteSettings['footer_description'] ?? 'Đơn vị Tiếp thị Sáng tạo & Hiệu suất đồng hành cùng doanh nghiệp xây dựng thương hiệu khác biệt và tăng trưởng bền vững.';
  $navHeading = $siteSettings['footer_nav_heading'] ?? 'Điều hướng';
  $servicesHeading = $siteSettings['footer_services_heading'] ?? 'Dịch vụ';
  $contactHeading = $siteSettings['footer_contact_heading'] ?? 'Liên hệ';
  $location = $siteSettings['contact_location'] ?? 'TP. Hồ Chí Minh, Việt Nam';
  $email = $siteSettings['contact_email'] ?? 'hello@beeagency.vn';
  $phone = $siteSettings['contact_phone'] ?? '+84 901 234 567';
  $fbLabel = $siteSettings['facebook_label'] ?? 'facebook.com/beeagency';
  $fbUrl = $siteSettings['facebook_url'] ?? 'https://www.facebook.com/share/1AdWHopJxa/?mibextid=wwXIfr';
  $copyright = $siteSettings['copyright_text'] ?? '© 2026 Bee Agency.';
  $navItems = $siteSettings['nav_items'] ?? [];
@endphp
<footer class="site-footer">
  <div class="editorial-container">
    <div class="row g-5">
      <div class="col-lg-4 col-md-6">
        <a href="{{ route('home') }}" class="brand-lockup mb-3">
          <span class="brand-logo-frame">
            <img src="{{ $logoUrl }}" alt="Logo {{ $brandMain }} {{ $brandAccent }}" class="brand-logo-img">
          </span>
          <span class="brand-wordmark footer-wordmark">{{ $brandMain }} <span>{{ $brandAccent }}</span></span>
        </a>
        <p class="footer-brand-desc mt-3 mb-0">{{ $footerDesc }}</p>
      </div>
      <div class="col-lg-2 col-md-6 col-6">
        <h3 class="footer-heading">{{ $navHeading }}</h3>
        <ul class="footer-links">
          @foreach($navItems as $item)
            @continue(!($item['visible'] ?? true))
            @php
              $href = !empty($item['route']) && Route::has($item['route']) ? route($item['route']) : ($item['url'] ?? '/');
            @endphp
            <li><a href="{{ $href }}" class="footer-link">{{ $item['label'] }}</a></li>
          @endforeach
        </ul>
      </div>
      <div class="col-lg-3 col-md-6 col-6">
        <h3 class="footer-heading">{{ $servicesHeading }}</h3>
        <ul class="footer-links">
          @foreach($footerServices as $service)
            <li><a href="{{ route('services') }}" class="footer-link">{{ $service->title }}</a></li>
          @endforeach
        </ul>
      </div>
      <div class="col-lg-3 col-md-6">
        <h3 class="footer-heading">{{ $contactHeading }}</h3>
        <ul class="footer-links">
          @if($location)
            <li><span class="footer-link">{{ $location }}</span></li>
          @endif
          @if($email)
            <li><a href="mailto:{{ $email }}" class="footer-link">{{ $email }}</a></li>
          @endif
          @if($phone)
            <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="footer-link">{{ $phone }}</a></li>
          @endif
          @if($fbUrl)
            <li>
              <a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer" class="footer-link">
                {{ $fbLabel }}
                <span class="icon-arrow-ext" aria-hidden="true">@include('partials.icon-arrow-ext')</span>
              </a>
            </li>
          @endif
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>{{ $copyright }}</span>
    </div>
  </div>
</footer>
