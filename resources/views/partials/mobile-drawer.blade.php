@php
  $mobileCta = $siteSettings['mobile_cta_text'] ?? 'Đặt lịch tư vấn chiến dịch';
  $fbLabel = $siteSettings['mobile_facebook_label'] ?? 'Fanpage Facebook Bee Agency';
  $fbUrl = $siteSettings['facebook_url'] ?? 'https://www.facebook.com/share/1AdWHopJxa/?mibextid=wwXIfr';
  $navItems = $siteSettings['nav_items'] ?? [
    ['label' => 'Trang chủ', 'route' => 'home', 'url' => '/', 'visible' => true],
    ['label' => 'Về chúng tôi', 'route' => 'about', 'url' => '/ve-chung-toi', 'visible' => true],
    ['label' => 'Dự án', 'route' => 'projects', 'url' => '/du-an', 'visible' => true],
    ['label' => 'Dịch vụ', 'route' => 'services', 'url' => '/dich-vu', 'visible' => true],
    ['label' => 'Tin tức', 'route' => 'news', 'url' => '/tin-tuc', 'visible' => true],
    ['label' => 'Tuyển dụng', 'route' => 'careers', 'url' => '/tuyen-dung', 'visible' => true],
  ];
@endphp
<div class="mobile-drawer" aria-hidden="true">
  <ul class="mobile-drawer-nav">
    @foreach($navItems as $item)
      @continue(!($item['visible'] ?? true))
      @php
        $href = !empty($item['route']) && Route::has($item['route']) ? route($item['route']) : ($item['url'] ?? '/');
        $isActive = !empty($item['route'])
          ? request()->routeIs($item['route'] . ($item['route'] === 'projects' || $item['route'] === 'news' ? '*' : ''))
          : request()->is(ltrim((string) ($item['url'] ?? ''), '/'));
      @endphp
      <li>
        <a href="{{ $href }}" class="mobile-drawer-link {{ $isActive ? 'active' : '' }}">{{ $item['label'] }}</a>
      </li>
    @endforeach
  </ul>

  <div class="mobile-drawer-footer">
    <button type="button" class="btn-editorial btn-editorial--yellow w-100" data-bs-toggle="modal"
      data-bs-target="#consultationModal">
      {{ $mobileCta }}
      <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
    </button>
    @if($fbUrl)
      <a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer"
        class="footer-social-btn justify-content-center">
        {{ $fbLabel }}
        <span class="icon-arrow-ext" aria-hidden="true">@include('partials.icon-arrow-ext')</span>
      </a>
    @endif
  </div>
</div>
