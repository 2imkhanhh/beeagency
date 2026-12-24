<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Brand & General
            ['group' => 'brand', 'key' => 'brand_main', 'label' => 'Tên thương hiệu chính', 'value' => 'Bee', 'type' => 'text', 'sort_order' => 1],
            ['group' => 'brand', 'key' => 'brand_accent', 'label' => 'Tên thương hiệu phụ', 'value' => 'Agency', 'type' => 'text', 'sort_order' => 2],
            ['group' => 'brand', 'key' => 'site_logo', 'label' => 'Logo thương hiệu', 'value' => '/assets/images/logo.jpg', 'type' => 'image', 'sort_order' => 3],
            ['group' => 'brand', 'key' => 'default_meta_description', 'label' => 'Mô tả SEO mặc định', 'value' => 'Bee Agency kiến tạo chiến lược thương hiệu, sáng tạo đa nền tảng và tăng trưởng hiệu suất thực chiến cho doanh nghiệp hiện đại.', 'type' => 'textarea', 'sort_order' => 4],

            // Header & Mobile Drawer
            ['group' => 'header', 'key' => 'header_cta_text', 'label' => 'Nút CTA trên Header', 'value' => 'Bắt đầu dự án', 'type' => 'text', 'sort_order' => 10],
            ['group' => 'header', 'key' => 'mobile_cta_text', 'label' => 'Nút CTA trên Mobile Menu', 'value' => 'Đặt lịch tư vấn chiến dịch', 'type' => 'text', 'sort_order' => 11],
            ['group' => 'header', 'key' => 'nav_items', 'label' => 'Menu điều hướng chính', 'value' => json_encode([
                ['label' => 'Trang chủ', 'route' => 'home', 'url' => '/', 'visible' => true],
                ['label' => 'Về chúng tôi', 'route' => 'about', 'url' => '/ve-chung-toi', 'visible' => true],
                ['label' => 'Dự án', 'route' => 'projects', 'url' => '/du-an', 'visible' => true],
                ['label' => 'Dịch vụ', 'route' => 'services', 'url' => '/dich-vu', 'visible' => true],
                ['label' => 'Tin tức', 'route' => 'news', 'url' => '/tin-tuc', 'visible' => true],
                ['label' => 'Tuyển dụng', 'route' => 'careers', 'url' => '/tuyen-dung', 'visible' => true],
            ], JSON_UNESCAPED_UNICODE), 'type' => 'json', 'sort_order' => 12],

            // Pre-footer CTA
            ['group' => 'prefooter', 'key' => 'prefooter_headline', 'label' => 'Tiêu đề Pre-footer (dùng [[...]] để tô vàng)', 'value' => 'Cùng kiến tạo bước tiến mới cho [[thương hiệu của bạn]].', 'type' => 'text', 'sort_order' => 20],
            ['group' => 'prefooter', 'key' => 'prefooter_cta_text', 'label' => 'Nút CTA Pre-footer', 'value' => 'Gửi yêu cầu cho chúng tôi', 'type' => 'text', 'sort_order' => 21],

            // Footer & Contact
            ['group' => 'footer', 'key' => 'footer_description', 'label' => 'Mô tả ngắn Footer', 'value' => 'Đơn vị Tiếp thị Sáng tạo & Hiệu suất đồng hành cùng doanh nghiệp xây dựng thương hiệu khác biệt và tăng trưởng bền vững.', 'type' => 'textarea', 'sort_order' => 30],
            ['group' => 'footer', 'key' => 'footer_nav_heading', 'label' => 'Tiêu đề cột Điều hướng', 'value' => 'Điều hướng', 'type' => 'text', 'sort_order' => 31],
            ['group' => 'footer', 'key' => 'footer_services_heading', 'label' => 'Tiêu đề cột Dịch vụ', 'value' => 'Dịch vụ', 'type' => 'text', 'sort_order' => 32],
            ['group' => 'footer', 'key' => 'footer_contact_heading', 'label' => 'Tiêu đề cột Liên hệ', 'value' => 'Liên hệ', 'type' => 'text', 'sort_order' => 33],
            ['group' => 'footer', 'key' => 'contact_location', 'label' => 'Địa điểm', 'value' => 'TP. Hồ Chí Minh, Việt Nam', 'type' => 'text', 'sort_order' => 34],
            ['group' => 'footer', 'key' => 'contact_email', 'label' => 'Email liên hệ', 'value' => 'hello@beeagency.vn', 'type' => 'text', 'sort_order' => 35],
            ['group' => 'footer', 'key' => 'contact_phone', 'label' => 'Số điện thoại', 'value' => '+84 901 234 567', 'type' => 'text', 'sort_order' => 36],
            ['group' => 'footer', 'key' => 'facebook_label', 'label' => 'Nhãn hiển thị Facebook', 'value' => 'facebook.com/beeagency', 'type' => 'text', 'sort_order' => 37],
            ['group' => 'footer', 'key' => 'mobile_facebook_label', 'label' => 'Nhãn Facebook trên Mobile', 'value' => 'Fanpage Facebook Bee Agency', 'type' => 'text', 'sort_order' => 38],
            ['group' => 'footer', 'key' => 'facebook_url', 'label' => 'Đường dẫn Facebook', 'value' => 'https://www.facebook.com/share/1AdWHopJxa/?mibextid=wwXIfr', 'type' => 'text', 'sort_order' => 39],
            ['group' => 'footer', 'key' => 'copyright_text', 'label' => 'Dòng bản quyền Footer', 'value' => '© 2026 Bee Agency.', 'type' => 'text', 'sort_order' => 40],

            // Consultation Modal
            ['group' => 'consult_modal', 'key' => 'consult_modal_title', 'label' => 'Tiêu đề Modal Tư vấn', 'value' => 'Đặt lịch tư vấn chiến dịch cùng Bee Agency', 'type' => 'text', 'sort_order' => 50],
            ['group' => 'consult_modal', 'key' => 'consult_success_message', 'label' => 'Thông báo gửi thành công', 'value' => 'Cảm ơn bạn đã gửi thông tin!', 'type' => 'textarea', 'sort_order' => 51],
        ];

        foreach ($settings as $item) {
            SiteSetting::updateOrCreate(
                ['key' => $item['key']],
                $item
            );
        }
    }
}
