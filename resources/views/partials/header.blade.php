<header class="site-header">
  <div class="editorial-container header-inner">
    <a href="{{ route('home') }}" class="brand-lockup" aria-label="Trang chủ Bee Agency">
      <span class="brand-logo-frame">
        <img src="{{ asset('assets/images/logo.jpg') }}" alt="Logo Bee Agency" class="brand-logo-img">
      </span>
      <span class="brand-wordmark">Bee <span>Agency</span></span>
    </a>

    <nav aria-label="Điều hướng chính">
      <ul class="nav-menu">
        <li>
          <a href="{{ route('home') }}"
            class="nav-link-editorial {{ request()->routeIs('home') ? 'active' : '' }}"
            @if(request()->routeIs('home')) aria-current="page" @endif>Trang chủ</a>
        </li>
        <li>
          <a href="{{ route('about') }}"
            class="nav-link-editorial {{ request()->routeIs('about') ? 'active' : '' }}"
            @if(request()->routeIs('about')) aria-current="page" @endif>Về chúng tôi</a>
        </li>
        <li>
          <a href="{{ route('projects') }}"
            class="nav-link-editorial {{ request()->routeIs('projects*') ? 'active' : '' }}"
            @if(request()->routeIs('projects*')) aria-current="page" @endif>Dự án</a>
        </li>
        <li>
          <a href="{{ route('services') }}"
            class="nav-link-editorial {{ request()->routeIs('services') ? 'active' : '' }}"
            @if(request()->routeIs('services')) aria-current="page" @endif>Dịch vụ</a>
        </li>
        <li>
          <a href="{{ route('news') }}"
            class="nav-link-editorial {{ request()->routeIs('news*') ? 'active' : '' }}"
            @if(request()->routeIs('news*')) aria-current="page" @endif>Tin tức</a>
        </li>
        <li>
          <a href="{{ route('careers') }}"
            class="nav-link-editorial {{ request()->routeIs('careers') ? 'active' : '' }}"
            @if(request()->routeIs('careers')) aria-current="page" @endif>Tuyển dụng</a>
        </li>
      </ul>
    </nav>

    <div class="header-actions">
      <button type="button" class="btn-editorial btn-editorial--primary btn-editorial--sm header-cta-desktop"
        data-magnetic data-bs-toggle="modal" data-bs-target="#consultationModal">
        Bắt đầu dự án
        <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
      </button>
      <button type="button" class="mobile-menu-toggle" aria-label="Mở menu điều hướng" aria-expanded="false">
        <span></span>
        <span></span>
      </button>
    </div>
  </div>
</header>

