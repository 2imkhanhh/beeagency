@php
  $modalTitle = $siteSettings['consult_modal_title'] ?? 'Đặt lịch tư vấn chiến dịch cùng Bee Agency';
  $successMsg = $siteSettings['consult_success_message'] ?? 'Cảm ơn bạn đã gửi thông tin! Giám đốc Chiến lược của Bee Agency sẽ liên hệ phản hồi trong vòng 24 giờ làm việc.';
@endphp
<div class="modal fade editorial-modal" id="consultationModal" tabindex="-1" aria-labelledby="consultationModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="h4 fw-bold mb-0" id="consultationModalLabel">{{ $modalTitle }}</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        <form id="consultationForm" action="{{ route('forms.consultation') }}" method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold" for="consultName">Họ và tên *</label>
              <input type="text" class="form-control" id="consultName" name="name" placeholder="Nguyễn Minh Anh" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold" for="consultCompany">Thương hiệu / Công ty *</label>
              <input type="text" class="form-control" id="consultCompany" name="company" placeholder="Tên doanh nghiệp" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold" for="consultEmail">Email công việc *</label>
              <input type="email" class="form-control" id="consultEmail" name="email" placeholder="name@company.vn" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold" for="consultPhone">Số điện thoại *</label>
              <input type="tel" class="form-control" id="consultPhone" name="phone" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold" for="consultService">Hạng mục quan tâm</label>
              <select class="form-select" id="consultService" name="service_interest">
                @foreach($consultServices as $service)
                  <option value="{{ $service->title }}">{{ $service->title }}</option>
                @endforeach
                <option value="Chiến dịch truyền thông tích hợp (IMC)">Chiến dịch truyền thông tích hợp (IMC)</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold" for="consultBrief">Mục tiêu chiến dịch của bạn *</label>
              <textarea class="form-control" id="consultBrief" name="brief" rows="3"
                placeholder="Chia sẻ ngắn gọn về sản phẩm, ngân sách dự kiến và thời gian triển khai..."
                required></textarea>
            </div>
            <div class="col-12">
              <div id="consultationFeedback" class="form-feedback">
                {{ $successMsg }}
              </div>
            </div>
            <div class="col-12 d-flex justify-content-end gap-2 mt-2">
              <button type="button" class="btn-editorial btn-editorial--outline btn-editorial--sm"
                data-bs-dismiss="modal">Đóng</button>
              <button type="submit" class="btn-editorial btn-editorial--primary btn-editorial--sm" data-magnetic>
                Gửi yêu cầu tư vấn
                <span class="btn-arrow" aria-hidden="true">@include('partials.icon-arrow-right')</span>
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
