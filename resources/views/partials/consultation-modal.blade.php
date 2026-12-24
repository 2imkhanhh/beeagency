<div class="modal fade editorial-modal" id="consultationModal" tabindex="-1" aria-labelledby="consultationModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="h4 fw-bold mb-0" id="consultationModalLabel">Đặt lịch tư vấn chiến dịch cùng Bee Agency</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        <form id="consultationForm">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold" for="consultName">Họ và tên *</label>
              <input type="text" class="form-control" id="consultName" placeholder="Nguyễn Minh Anh" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold" for="consultCompany">Thương hiệu / Công ty *</label>
              <input type="text" class="form-control" id="consultCompany" placeholder="Tên doanh nghiệp" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold" for="consultEmail">Email công việc *</label>
              <input type="email" class="form-control" id="consultEmail" placeholder="name@company.vn" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold" for="consultService">Hạng mục quan tâm</label>
              <select class="form-select" id="consultService">
                <option value="Branding">Chiến lược &amp; Nhận diện Thương hiệu</option>
                <option value="Performance">Quảng cáo Hiệu suất</option>
                <option value="Social">Mạng xã hội &amp; Nội dung</option>
                <option value="Production">Sản xuất Sáng tạo</option>
                <option value="IMC">Chiến dịch truyền thông tích hợp (IMC)</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold" for="consultBrief">Mục tiêu chiến dịch của bạn *</label>
              <textarea class="form-control" id="consultBrief" rows="3"
                placeholder="Chia sẻ ngắn gọn về sản phẩm, ngân sách dự kiến và thời gian triển khai..."
                required></textarea>
            </div>
            <div class="col-12">
              <div id="consultationFeedback" class="form-feedback">
                Cảm ơn bạn đã gửi thông tin! Giám đốc Chiến lược của Bee Agency sẽ liên hệ phản hồi trong vòng 24 giờ
                làm việc.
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

