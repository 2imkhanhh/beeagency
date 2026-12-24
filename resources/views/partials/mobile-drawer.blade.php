<div class="mobile-drawer" aria-hidden="true">
  <ul class="mobile-drawer-nav">
    <li><a href="{{ route('home') }}" class="mobile-drawer-link {{ request()->routeIs('home') ? 'active' : '' }}">Trang chủ</a></li>
    <li><a href="{{ route('about') }}" class="mobile-drawer-link {{ request()->routeIs('about') ? 'active' : '' }}">Về chúng tôi</a></li>
    <li><a href="{{ route('projects') }}" class="mobile-drawer-link {{ request()->routeIs('projects*') ? 'active' : '' }}">Dự án</a></li>
    <li><a href="{{ route('services') }}" class="mobile-drawer-link {{ request()->routeIs('services') ? 'active' : '' }}">Dịch vụ</a></li>
    <li><a href="{{ route('news') }}" class="mobile-drawer-link {{ request()->routeIs('news*') ? 'active' : '' }}">Tin tức</a></li>
    <li><a href="{{ route('careers') }}" class="mobile-drawer-link {{ request()->routeIs('careers') ? 'active' : '' }}">Tuyển dụng</a></li>
  </ul>

  <div class="mobile-drawer-footer">
    <button type="button" class="btn-editorial btn-editorial--yellow w-100" data-bs-toggle="modal"
      data-bs-target="#consultationModal">
      Đặt lịch tư vấn chiến dịch
      <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
    </button>
    <a href="https://www.facebook.com/share/1AdWHopJxa/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer"
      class="footer-social-btn justify-content-center">
      Fanpage Facebook Bee Agency
      <span class="icon-arrow-ext" aria-hidden="true">@include('partials.icon-arrow-ext')</span>
    </a>
  </div>
</div>

