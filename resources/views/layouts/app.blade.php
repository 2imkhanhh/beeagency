@php
  use App\Services\SiteContentService;
  $brandMain = $siteSettings['brand_main'] ?? 'Bee';
  $brandAccent = $siteSettings['brand_accent'] ?? 'Agency';
  $defaultMeta = $siteSettings['default_meta_description'] ?? 'Bee Agency kiến tạo chiến lược thương hiệu, sáng tạo đa nền tảng và tăng trưởng hiệu suất thực chiến cho doanh nghiệp hiện đại.';
@endphp
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', trim($brandMain . ' ' . $brandAccent))</title>
  <meta name="description"
    content="@yield('meta_description', $defaultMeta)">

  <!-- Google Fonts (Vietnamese Support) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap"
    rel="stylesheet">

  <!-- Bootstrap 5.3.3 CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Core & Page Stylesheets -->
  <link rel="stylesheet" href="{{ asset('css/variables.css') }}">
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/animations.css') }}">
  @stack('styles')
  @stack('head_scripts')
</head>

<body class="@yield('body_class')"
  @if(View::hasSection('body_id')) id="@yield('body_id')" @endif
  data-project-base-url="{{ route('projects') }}"
  data-article-base-url="{{ route('news') }}"
  @stack('body_attrs')>
  <div class="scroll-progress-bar" aria-hidden="true"></div>

  @stack('preloader')

  @include('partials.header')
  @include('partials.mobile-drawer')

  <main>
    @yield('content')
    @include('partials.prefooter')
  </main>

  @include('partials.footer')

  @stack('modals')
  @include('partials.consultation-modal')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @section('footer_animations')
    <script src="{{ asset('js/animations.js') }}"></script>
  @show
  <script src="{{ asset('js/main.js') }}"></script>
  @stack('scripts')
</body>

</html>
