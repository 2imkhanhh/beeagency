@php
  use App\Services\SiteContentService;
  $brandMain = $siteSettings['brand_main'] ?? 'Bee';
  $brandAccent = $siteSettings['brand_accent'] ?? 'Agency';
  $logoUrl = SiteContentService::resolveImageUrl($siteSettings['site_logo'] ?? '/assets/images/logo.jpg');
  $headerCta = $siteSettings['header_cta_text'] ?? 'Bắt đầu dự án';
  $navItems = $siteSettings['nav_items'] ?? [
    ['label' => 'Trang chủ', 'route' => 'home', 'url' => '/', 'visible' => true],
    ['label' => 'Về chúng tôi', 'route' => 'about', 'url' => '/ve-chung-toi', 'visible' => true],
    ['label' => 'Dự án', 'route' => 'projects', 'url' => '/du-an', 'visible' => true],
    ['label' => 'Dịch vụ', 'route' => 'services', 'url' => '/dich-vu', 'visible' => true],
    ['label' => 'Tin tức', 'route' => 'news', 'url' => '/tin-tuc', 'visible' => true],
    ['label' => 'Tuyển dụng', 'route' => 'careers', 'url' => '/tuyen-dung', 'visible' => true],
  ];
@endphp
<header class="site-header">
  <div class="editorial-container header-inner">
    <a href="{{ route('home') }}" class="brand-lockup" aria-label="Trang chủ {{ $brandMain }} {{ $brandAccent }}">
      <span class="brand-logo-frame">
        <img src="{{ $logoUrl }}" alt="Logo {{ $brandMain }} {{ $brandAccent }}" class="brand-logo-img">
      </span>
      <span class="brand-wordmark">{{ $brandMain }} <span>{{ $brandAccent }}</span></span>
    </a>

    <nav aria-label="Điều hướng chính">
      <ul class="nav-menu">
        @foreach($navItems as $item)
          @continue(!($item['visible'] ?? true))
          @php
            $href = !empty($item['route']) && Route::has($item['route']) ? route($item['route']) : ($item['url'] ?? '/');
            $isActive = !empty($item['route'])
              ? request()->routeIs($item['route'] . ($item['route'] === 'projects' || $item['route'] === 'news' ? '*' : ''))
              : request()->is(ltrim((string) ($item['url'] ?? ''), '/'));
          @endphp
          <li>
            <a href="{{ $href }}"
              class="nav-link-editorial {{ $isActive ? 'active' : '' }}"
              @if($isActive) aria-current="page" @endif>{{ $item['label'] }}</a>
          </li>
        @endforeach
      </ul>
    </nav>

    <div class="header-actions">
      <button type="button" class="btn-editorial btn-editorial--primary btn-editorial--sm header-cta-desktop"
        data-magnetic data-bs-toggle="modal" data-bs-target="#consultationModal">
        {{ $headerCta }}
        <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
      </button>
      <button type="button" class="mobile-menu-toggle" aria-label="Mở menu điều hướng" aria-expanded="false">
        <span></span>
        <span></span>
      </button>
    </div>
  </div>
</header>
