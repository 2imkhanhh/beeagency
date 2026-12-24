<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                ['label' => 'Dự án tiêu biểu', 'value' => '6'],
                ['label' => 'Bài viết tin tức', 'value' => '9'],
                ['label' => 'Dịch vụ cốt lõi', 'value' => '5'],
                ['label' => 'Vị trí tuyển dụng', 'value' => '6'],
            ],
            'modules' => [
                [
                    'title' => 'Quản lý Dự án',
                    'badge' => 'Projects',
                    'description' => 'Thêm, sửa, xóa hồ sơ dự án và nội dung chi tiết Bối cảnh / Thách thức / Giải pháp.',
                ],
                [
                    'title' => 'Quản lý Tin tức',
                    'badge' => 'Articles',
                    'description' => 'Soạn thảo bài viết, phân loại chuyên mục và chọn bài viết nổi bật.',
                ],
                [
                    'title' => 'Quản lý Tuyển dụng',
                    'badge' => 'Careers',
                    'description' => 'Đăng tin tuyển dụng theo phòng ban và tiếp nhận hồ sơ ứng viên.',
                ],
                [
                    'title' => 'Yêu cầu Tư vấn',
                    'badge' => 'Leads',
                    'description' => 'Theo dõi danh sách khách hàng gửi biểu mẫu tư vấn chiến dịch.',
                ],
                [
                    'title' => 'Quản lý Dịch vụ',
                    'badge' => 'Services',
                    'description' => 'Cập nhật 5 trụ cột năng lực và quy trình hợp tác 4 bước.',
                ],
                [
                    'title' => 'Cấu hình Chung',
                    'badge' => 'Settings',
                    'description' => 'Thông tin liên hệ, liên kết mạng xã hội và đối tác đồng hành.',
                ],
            ],
        ]);
    }
}

