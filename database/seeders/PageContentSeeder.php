<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class PageContentSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'page_key' => 'home',
                'page_name' => 'Trang chủ',
                'seo_title' => 'Bee Agency - Agency Sáng Tạo & Tiếp Thị Hiệu Suất',
                'seo_description' => 'Bee Agency kiến tạo chiến lược thương hiệu, sáng tạo đa nền tảng và tăng trưởng hiệu suất thực chiến cho doanh nghiệp hiện đại.',
                'hero_lines' => [
                    'Biến sự chú ý',
                    'thành [[tăng trưởng]]',
                    'bền vững.',
                ],
                'hero_description' => 'Bee Agency kết hợp tư duy chiến lược sắc bén, sáng tạo giàu tính biên tập và hệ thống tối ưu hiệu suất dữ liệu để đưa thương hiệu Việt vươn tầm dẫn đầu.',
                'hero_image' => null,
                'hero_image_alt' => null,
                'sections' => [
                    'hero_primary_cta' => 'Khởi động chiến dịch',
                    'hero_primary_cta_url' => '',
                    'hero_secondary_cta' => 'Xem hồ sơ dự án',
                    'hero_secondary_cta_url' => '/du-an',
                    'manifesto_eyebrow' => 'Tuyên ngôn làm nghề',
                    'manifesto_text' => 'Chúng tôi không sản xuất quảng cáo ồn ào trôi qua trong một cái lướt tay. Bee Agency kiến tạo [[trải nghiệm thương hiệu]] chạm đúng tâm lý, đo lường bằng [[dữ liệu thực chiến]] và chuyển hóa thành [[doanh thu đột phá]] cho đối tác.',
                    'projects_eyebrow' => 'Dự án tiêu biểu',
                    'projects_cta' => 'Tất cả dự án',
                    'services_eyebrow' => 'Năng lực cốt lõi',
                    'services_cta' => 'Khám phá chi tiết',
                    'partners_eyebrow' => 'Đối tác & Thương hiệu đồng hành',
                    'news_eyebrow' => 'Góc nhìn & Phân tích',
                    'news_cta' => 'Xem tất cả bài viết',
                    'video_eyebrow' => 'TVC giới thiệu',
                    'video_url' => 'https://www.youtube.com/watch?v=IqrlWBKqAqc',
                ],
            ],
            [
                'page_key' => 'about',
                'page_name' => 'Về chúng tôi',
                'seo_title' => 'Về chúng tôi — Bee Agency',
                'seo_description' => 'Câu chuyện thương hiệu, triết lý làm nghề, đội ngũ lãnh đạo và đối tác đồng hành cùng Bee Agency.',
                'hero_lines' => [
                    'Tư duy tổ ong:',
                    'Kỷ luật, linh hoạt',
                    'và giàu tính kết nối.',
                ],
                'hero_description' => 'Ra đời từ niềm tin rằng sự sáng tạo xuất sắc chỉ thực sự có giá trị khi tạo ra tăng trưởng đo đếm được, Bee Agency quy tụ những chiến lược gia, giám đốc sáng tạo và chuyên gia dữ liệu cùng chung khát vọng nâng chuẩn ngành Tiếp thị Việt.',
                'hero_image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=85',
                'hero_image_alt' => 'Đội ngũ Bee Agency thảo luận chiến lược tại studio',
                'sections' => [
                    'philosophy_eyebrow' => 'Triết lý vận hành',
                    'philosophy_text' => 'Chúng tôi coi mỗi thương hiệu là một hệ sinh thái sống. Khi [[thấu hiểu văn hóa]] gặp gỡ [[thẩm mỹ tinh gọn]] và hệ thống [[phân phối chính xác]], tăng trưởng là kết quả tất yếu.',
                    'team_eyebrow' => 'Ban điều hành',
                    'partners_eyebrow' => 'Đối tác & Thương hiệu đồng hành',
                ],
            ],
            [
                'page_key' => 'projects',
                'page_name' => 'Dự án',
                'seo_title' => 'Dự án tiêu biểu — Bee Agency',
                'seo_description' => 'Khám phá các chiến dịch Branding, Performance Marketing, Social & Content và Creative Production thực chiến bởi Bee Agency.',
                'hero_lines' => [
                    'Những chiến dịch',
                    'chứng minh bằng',
                    '[[con số thực tế.]]',
                ],
                'hero_description' => 'Mỗi dự án là một bài toán tăng trưởng riêng biệt — nơi chiến lược, sáng tạo và tối ưu chuyển đổi kết hợp chặt chẽ. Nhấn vào từng thẻ để xem chi tiết hồ sơ dự án.',
                'hero_image' => 'https://images.unsplash.com/photo-1603201667230-bd139210db18?auto=format&fit=crop&w=1200&q=85',
                'hero_image_alt' => 'Đội ngũ Bee Agency triển khai chiến dịch cho đối tác',
                'sections' => [
                    'detail_step_1_title' => 'Bối cảnh',
                    'detail_step_2_title' => 'Thách thức',
                    'detail_step_3_title' => 'Giải pháp từ Bee Agency',
                    'related_eyebrow' => 'Dự án liên quan',
                    'related_cta' => 'Xem tất cả dự án',
                ],
            ],
            [
                'page_key' => 'services',
                'page_name' => 'Dịch vụ',
                'seo_title' => 'Dịch vụ - Bee Agency',
                'seo_description' => 'Hệ sinh thái giải pháp tiếp thị toàn diện: Chiến lược Thương hiệu, Quảng cáo Hiệu suất, Mạng xã hội, Sản xuất Sáng tạo và Truyền thông.',
                'hero_lines' => [
                    'Giải pháp tích hợp',
                    'từ định vị đến',
                    '[[tăng trưởng doanh thu.]]',
                ],
                'hero_description' => 'Mỗi doanh nghiệp có một điểm nghẽn tăng trưởng khác nhau. Bee Agency thiết kế các gói giải pháp may đo kết nối chặt chẽ giữa chiến lược dài hạn và hiệu suất chuyển đổi hàng ngày.',
                'hero_image' => 'https://images.unsplash.com/photo-1542744173-05336fcc7ad4?auto=format&fit=crop&w=1200&q=85',
                'hero_image_alt' => 'Đội ngũ Bee Agency hoạch định giải pháp tiếp thị tích hợp',
                'sections' => [
                    'services_eyebrow' => 'Năng lực cốt lõi',
                    'process_eyebrow' => 'Quy trình làm việc',
                    'process_title' => 'Quy trình hợp tác 4 bước tinh gọn',
                ],
            ],
            [
                'page_key' => 'news',
                'page_name' => 'Tin tức',
                'seo_title' => 'Tin tức & Góc nhìn - Bee Agency',
                'seo_description' => 'Tin tức hoạt động, góc nhìn thị trường và phân tích chuyên sâu về chiến lược thương hiệu từ Bee Agency.',
                'hero_lines' => [
                    'Góc nhìn từ thực tế',
                    'làm nghề & chuyển động',
                    '[[thị trường Việt Nam.]]',
                ],
                'hero_description' => 'Tổng hợp các phân tích xu hướng, bài học triển khai chiến dịch thực chiến và những cập nhật mới nhất từ đội ngũ Bee Agency.',
                'hero_image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=85',
                'hero_image_alt' => 'Đội ngũ Bee Agency trao đổi góc nhìn chiến lược',
                'sections' => [
                    'featured_badge' => 'Bài viết nổi bật',
                    'related_eyebrow' => 'Bài viết liên quan',
                    'related_cta' => 'Xem tất cả bài viết',
                ],
            ],
            [
                'page_key' => 'careers',
                'page_name' => 'Tuyển dụng',
                'seo_title' => 'Tuyển dụng - Bee Agency',
                'seo_description' => 'Cơ hội nghề nghiệp, môi trường làm việc sáng tạo và văn hóa tăng trưởng cùng Bee Agency.',
                'hero_lines' => [
                    'Nơi những bộ óc',
                    'tò mò & kỷ luật',
                    'tạo nên [[chuẩn mực mới.]]',
                ],
                'hero_description' => 'Tại Bee Agency, chúng tôi trân trọng sự chủ động, thẳng thắn trong phản biện ý tưởng và tạo không gian để mỗi thành viên làm chủ dự án thực tế cùng các thương hiệu lớn.',
                'hero_image' => 'https://images.unsplash.com/photo-1603201667230-bd139210db18?auto=format&fit=crop&w=1200&q=85',
                'hero_image_alt' => 'Buổi thảo luận sáng tạo tại Bee Agency',
                'sections' => [
                    'benefits_eyebrow' => 'Vì sao chọn Bee Agency',
                    'benefits_title' => 'Quyền lợi & Văn hóa làm việc',
                    'jobs_eyebrow' => 'Vị trí đang tuyển dụng',
                    'apply_button_text' => 'Ứng tuyển ngay',
                    'apply_modal_eyebrow' => 'Biểu mẫu ứng tuyển',
                    'apply_success_message' => 'Hồ sơ của bạn đã được gửi thành công! Bộ phận Tuyển dụng của Bee Agency sẽ liên hệ hẹn trao đổi trong vòng 3 ngày làm việc.',
                ],
            ],
        ];

        foreach ($pages as $page) {
            PageContent::updateOrCreate(
                ['page_key' => $page['page_key']],
                $page
            );
        }
    }
}

