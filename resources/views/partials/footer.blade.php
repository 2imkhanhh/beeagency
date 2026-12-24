<footer class="site-footer">
  <div class="editorial-container">
    <div class="row g-5">
      <div class="col-lg-4 col-md-6">
        <a href="{{ route('home') }}" class="brand-lockup mb-3">
          <span class="brand-logo-frame">
            <img src="{{ asset('assets/images/logo.jpg') }}" alt="Logo Bee Agency" class="brand-logo-img">
          </span>
          <span class="brand-wordmark footer-wordmark">Bee <span>Agency</span></span>
        </a>
        <p class="footer-brand-desc mt-3 mb-0">Đơn vị Tiếp thị Sáng tạo &amp; Hiệu suất đồng hành cùng doanh nghiệp xây
          dựng thương hiệu khác biệt và tăng trưởng bền vững.</p>
      </div>
      <div class="col-lg-2 col-md-6 col-6">
        <h3 class="footer-heading">Điều hướng</h3>
        <ul class="footer-links">
          <li><a href="{{ route('home') }}" class="footer-link">Trang chủ</a></li>
          <li><a href="{{ route('about') }}" class="footer-link">Về chúng tôi</a></li>
          <li><a href="{{ route('projects') }}" class="footer-link">Dự án</a></li>
          <li><a href="{{ route('services') }}" class="footer-link">Dịch vụ</a></li>
          <li><a href="{{ route('news') }}" class="footer-link">Tin tức</a></li>
          <li><a href="{{ route('careers') }}" class="footer-link">Tuyển dụng</a></li>
        </ul>
      </div>
      <div class="col-lg-3 col-md-6 col-6">
        <h3 class="footer-heading">Dịch vụ</h3>
        <ul class="footer-links">
          <li><a href="{{ route('services') }}" class="footer-link">Chiến lược &amp; Nhận diện Thương hiệu</a></li>
          <li><a href="{{ route('services') }}" class="footer-link">Quảng cáo Hiệu suất</a></li>
          <li><a href="{{ route('services') }}" class="footer-link">Quản trị Mạng xã hội</a></li>
          <li><a href="{{ route('services') }}" class="footer-link">Sản xuất Sáng tạo</a></li>
          <li><a href="{{ route('services') }}" class="footer-link">Hoạch định Truyền thông &amp; PR</a></li>
        </ul>
      </div>
      <div class="col-lg-3 col-md-6">
        <h3 class="footer-heading">Liên hệ</h3>
        <ul class="footer-links">
          <li><span class="footer-link">TP. Hồ Chí Minh, Việt Nam</span></li>
          <li><a href="mailto:hello@beeagency.vn" class="footer-link">hello@beeagency.vn</a></li>
          <li><a href="tel:+84901234567" class="footer-link">+84 901 234 567</a></li>
          <li>
            <a href="https://www.facebook.com/share/1AdWHopJxa/?mibextid=wwXIfr" target="_blank"
              rel="noopener noreferrer" class="footer-link">
              facebook.com/beeagency
              <span class="icon-arrow-ext" aria-hidden="true">@include('partials.icon-arrow-ext')</span>
            </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2026 Bee Agency.</span>
    </div>
  </div>
</footer>

