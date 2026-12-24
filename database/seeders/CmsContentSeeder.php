<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\CareerBenefit;
use App\Models\CoreValue;
use App\Models\Department;
use App\Models\HomeMetric;
use App\Models\JobPosting;
use App\Models\Partner;
use App\Models\ProcessStep;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\TickerKeyword;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CmsContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Home Metrics
        if (HomeMetric::count() === 0) {
            $metrics = [
                ['target_value' => '150', 'prefix' => null, 'suffix' => '+', 'label' => 'Chiến dịch truyền thông tích hợp & hiệu suất triển khai thành công', 'sort_order' => 1],
                ['target_value' => '48', 'prefix' => null, 'suffix' => '+', 'label' => 'Thương hiệu bán lẻ trực tiếp, Bán lẻ & Công nghệ đồng hành', 'sort_order' => 2],
                ['target_value' => '3.8', 'prefix' => null, 'suffix' => 'x', 'label' => 'Tỷ suất hoàn vốn quảng cáo (ROAS) trung bình trên các chiến dịch', 'sort_order' => 3],
                ['target_value' => '94', 'prefix' => null, 'suffix' => '%', 'label' => 'Tỷ lệ khách hàng tiếp tục gia hạn hợp tác hàng năm', 'sort_order' => 4],
            ];
            foreach ($metrics as $m) {
                HomeMetric::create($m + ['is_active' => true]);
            }
        }

        // 2. Ticker Keywords
        if (TickerKeyword::count() === 0) {
            foreach (['Chiến lược', 'Sáng tạo', 'Hiệu suất', 'Thương hiệu', 'Truyền thông'] as $idx => $word) {
                TickerKeyword::create(['word' => $word, 'sort_order' => $idx + 1, 'is_active' => true]);
            }
        }

        // 3. Core Values
        if (CoreValue::count() === 0) {
            $values = [
                [
                    'number_label' => '01',
                    'title' => 'Tầm nhìn & Sứ mệnh',
                    'description' => 'Trở thành đối tác tăng trưởng chiến lược đáng tin cậy nhất cho các thương hiệu tham vọng tại Việt Nam và Đông Nam Á, nơi sáng tạo và hiệu suất luôn song hành.',
                    'sort_order' => 1,
                ],
                [
                    'number_label' => '02',
                    'title' => 'Thẩm mỹ có chủ đích',
                    'description' => 'Mỗi đường nét thiết kế, câu chữ hay khung hình đều phục vụ một mục tiêu nhận thức rõ ràng: giúp thương hiệu nổi bật giữa nhiễu loạn thông tin.',
                    'sort_order' => 2,
                ],
                [
                    'number_label' => '03',
                    'title' => 'Minh bạch dữ liệu',
                    'description' => 'Mọi chiến dịch đều vận hành trên bảng điều khiển số liệu thực tế. Chúng tôi chịu trách nhiệm đến cùng với từng đồng ngân sách khách hàng tin tưởng giao phó.',
                    'sort_order' => 3,
                ],
            ];
            foreach ($values as $v) {
                CoreValue::create($v + ['is_active' => true]);
            }
        }

        // 4. Team Members
        if (TeamMember::count() === 0) {
            $members = [
                [
                    'name' => 'Minh Thư Nguyễn',
                    'role' => 'Giám đốc Điều hành & Nhà sáng lập',
                    'bio' => '11 năm kinh nghiệm hoạch định chiến lược tăng trưởng cho các tập đoàn hàng tiêu dùng và thương hiệu bán lẻ trực tiếp.',
                    'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=900&q=85',
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Hoàng Nam Trần',
                    'role' => 'Giám đốc Sáng tạo Điều hành',
                    'bio' => 'Chủ nhân nhiều giải thưởng thiết kế và chiến dịch tích hợp, dẫn dắt ngôn ngữ thị giác tối giản của Bee Agency.',
                    'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=900&q=85',
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Khánh Linh Phạm',
                    'role' => 'Trưởng bộ phận Hiệu suất & Truyền thông',
                    'bio' => 'Chuyên gia tối ưu phễu chuyển đổi và phân bổ ngân sách đa kênh với hơn 120 tỷ đồng đã vận hành.',
                    'photo' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=900&q=85',
                    'sort_order' => 3,
                ],
                [
                    'name' => 'Đức Anh Lê',
                    'role' => 'Trưởng bộ phận Sản xuất Sáng tạo',
                    'bio' => 'Đạo diễn hình ảnh đứng sau các phim thương hiệu, bộ ảnh thời trang và phòng lab sản xuất nội dung tốc độ cao.',
                    'photo' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=900&q=85',
                    'sort_order' => 4,
                ],
            ];
            foreach ($members as $member) {
                TeamMember::create($member + ['is_active' => true]);
            }
        }

        // 5. Partners
        if (Partner::count() === 0) {
            $partners = [
                ['name' => 'Solara Botanics', 'logo' => '/assets/images/partners/solara.svg', 'sort_order' => 1],
                ['name' => 'Kinetix Pay', 'logo' => '/assets/images/partners/kinetix.svg', 'sort_order' => 2],
                ['name' => 'Aura Roastery', 'logo' => '/assets/images/partners/aura.svg', 'sort_order' => 3],
                ['name' => 'Velo Mobility', 'logo' => '/assets/images/partners/velo.svg', 'sort_order' => 4],
                ['name' => 'Moda Living', 'logo' => '/assets/images/partners/moda.svg', 'sort_order' => 5],
                ['name' => 'Pulse Workspace', 'logo' => '/assets/images/partners/pulse.svg', 'sort_order' => 6],
                ['name' => 'Veritas Audio', 'logo' => '/assets/images/partners/veritas.svg', 'sort_order' => 7],
            ];
            foreach ($partners as $p) {
                Partner::create($p + ['is_active' => true]);
            }
        }

        // 6. Services
        $services = [
            [
                'number_label' => '01',
                'slug' => 'chien-luoc-nhan-dien-thuong-hieu',
                'title' => 'Chiến lược & Nhận diện Thương hiệu',
                'short_description' => 'Xây dựng nền móng thương hiệu khác biệt từ nghiên cứu thị trường, chân dung khách hàng, định vị chiến lược đến hệ thống nhận diện thị giác và bộ quy chuẩn thương hiệu đồng nhất trên mọi điểm chạm.',
                'description' => 'Xây dựng nền móng thương hiệu khác biệt từ nghiên cứu thị trường, chân dung khách hàng, định vị chiến lược đến hệ thống nhận diện thị giác đồng nhất trên mọi điểm chạm.',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=900&q=85',
                'sort_order' => 1,
            ],
            [
                'number_label' => '02',
                'slug' => 'quang-cao-hieu-suat',
                'title' => 'Quảng cáo Hiệu suất',
                'short_description' => 'Thiết lập và tối ưu phễu chuyển đổi đa kênh Meta, Google, TikTok Ads dựa trên dữ liệu thực tế, liên tục thử nghiệm sáng tạo để giảm chi phí thu hút khách hàng và tối đa hóa tỷ suất hoàn vốn.',
                'description' => 'Thiết lập và tối ưu phễu chuyển đổi đa kênh (Meta, Google Tìm kiếm/Mua sắm, TikTok Ads, sàn thương mại điện tử) dựa trên dữ liệu thực tế, tập trung giảm chi phí thu hút khách hàng và nâng cao tỷ suất hoàn vốn bền vững.',
                'image' => 'https://images.unsplash.com/photo-1542744173-05336fcc7ad4?auto=format&fit=crop&w=900&q=85',
                'sort_order' => 2,
            ],
            [
                'number_label' => '03',
                'slug' => 'quan-tri-mang-xa-hoi',
                'title' => 'Quản trị Mạng xã hội',
                'short_description' => 'Biến các kênh mạng xã hội thành tạp chí thương hiệu có bản sắc riêng: xây dựng nội dung định kỳ, phát triển cộng đồng trung thành và triển khai chiến lược hợp tác người ảnh hưởng tự nhiên.',
                'description' => 'Quản trị hệ sinh thái kênh Facebook, Instagram, TikTok và LinkedIn theo giọng văn riêng của thương hiệu. Kết hợp chuỗi nội dung video ngắn và chiến lược hợp tác người ảnh hưởng tự nhiên.',
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=900&q=85',
                'sort_order' => 3,
            ],
            [
                'number_label' => '04',
                'slug' => 'san-xuat-sang-tao',
                'title' => 'Sản xuất Sáng tạo',
                'short_description' => 'Xưởng sản xuất nội bộ từ ý tưởng chủ đạo đến thực thi hoàn chỉnh: sản xuất phim quảng cáo, phim kỹ thuật số, hình ảnh chủ đạo chiến dịch, bộ ảnh thời trang và chuỗi video ngắn tốc độ cao.',
                'description' => 'Từ ý tưởng chủ đạo đến thực thi hoàn chỉnh: sản xuất phim quảng cáo, phim thương hiệu, bộ ảnh thời trang sản phẩm, hình ảnh chủ đạo chiến dịch và nội dung video ngắn tốc độ cao.',
                'image' => 'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?auto=format&fit=crop&w=900&q=85',
                'sort_order' => 4,
            ],
            [
                'number_label' => '05',
                'slug' => 'hoach-dinh-truyen-thong-pr',
                'title' => 'Hoạch định Truyền thông & PR',
                'short_description' => 'Hoạch định ngân sách truyền thông bài bản, kết nối báo chí chính thống, trang tin chuyên ngành và hệ thống bảng quảng cáo ngoài trời, màn hình kỹ thuật số trọng điểm toàn quốc.',
                'description' => 'Hoạch định và tối ưu chi phí mua quảng cáo trên hệ thống báo chí chính thống, trang tin chuyên ngành, màn hình quảng cáo ngoài trời trọng điểm và các nền tảng giải trí.',
                'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=900&q=85',
                'sort_order' => 5,
            ],
        ];
        foreach ($services as $s) {
            Service::updateOrCreate(['slug' => $s['slug']], $s + [
                'show_on_home' => true,
                'show_in_consult_modal' => true,
                'is_active' => true,
            ]);
        }

        // 7. Process Steps
        if (ProcessStep::count() === 0) {
            $steps = [
                ['step_number' => '01', 'title' => 'Khám phá & Kiểm toán', 'description' => 'Kiểm toán dữ liệu hiện tại, phân tích đối thủ, phỏng vấn đội ngũ nội bộ và tìm ra điểm đòn bẩy tăng trưởng.', 'sort_order' => 1],
                ['step_number' => '02', 'title' => 'Hoạch định Chiến lược', 'description' => 'Xây dựng lộ trình mục tiêu, thông điệp chủ đạo, cấu trúc kênh phân phối và kịch bản ngân sách theo từng giai đoạn.', 'sort_order' => 2],
                ['step_number' => '03', 'title' => 'Sản xuất & Thực thi', 'description' => 'Sản xuất tài nguyên sáng tạo, thiết lập hệ thống đo lường và đồng loạt kích hoạt chiến dịch trên các nền tảng mục tiêu.', 'sort_order' => 3],
                ['step_number' => '04', 'title' => 'Tối ưu hóa Liên tục', 'description' => 'Theo dõi chỉ số hàng ngày, thử nghiệm thông điệp liên tục và báo cáo minh bạch giúp tối đa hóa lợi nhuận thực tế.', 'sort_order' => 4],
            ];
            foreach ($steps as $step) {
                ProcessStep::create($step + ['is_active' => true]);
            }
        }

        // 8. Project Categories & Projects
        $projCatMap = [];
        foreach ([
            ['slug' => 'branding', 'name' => 'Thương hiệu', 'sort_order' => 1],
            ['slug' => 'performance', 'name' => 'Quảng cáo Hiệu suất', 'sort_order' => 2],
            ['slug' => 'social', 'name' => 'Mạng xã hội & Nội dung', 'sort_order' => 3],
            ['slug' => 'production', 'name' => 'Sản xuất Sáng tạo', 'sort_order' => 4],
        ] as $cat) {
            $model = ProjectCategory::updateOrCreate(['slug' => $cat['slug']], $cat + ['is_active' => true]);
            $projCatMap[$cat['slug']] = $model->id;
        }

        $projects = [
            [
                'slug' => 'solara-skincare',
                'client' => 'Solara Botanics',
                'title' => 'Tái định vị thương hiệu mỹ phẩm thuần chay cho thế hệ Gen Z',
                'summary' => 'Chuẩn hóa nhận diện thị giác tối giản, chiến dịch "Rạng rỡ không ồn ào" và phễu thương mại điện tử trực tiếp.',
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1400&q=85',
                'background' => 'Solara Botanics gia nhập thị trường mỹ phẩm Việt Nam đầy cạnh tranh với dòng sản phẩm chiết xuất tự nhiên, cần một bản sắc thị giác tối giản nhưng giàu sức bật để chinh phục phân khúc 20–32 tuổi.',
                'challenge' => 'Thương hiệu thiếu sự đồng nhất giữa nhận diện bao bì, thông điệp truyền thông trên mạng xã hội và trang thương mại điện tử khiến tỷ lệ chuyển đổi ở phễu giữa bị chững lại.',
                'solution' => 'Bee Agency tái cấu trúc kiến trúc thương hiệu, thiết kế hệ thống nhận diện mang hơi thở biên tập hiện đại, kết hợp chiến dịch truyền thông tích hợp "Tỏa sáng không ồn ào" cùng 45 nhà sáng tạo nội dung và phễu quảng cáo hiệu suất đa tầng.',
                'kpis' => [
                    ['value' => '3.8x', 'label' => 'Tỷ suất hoàn vốn (ROAS) trung bình 90 ngày đầu'],
                    ['value' => '+215%', 'label' => 'Tăng trưởng doanh thu bán lẻ trực tiếp'],
                    ['value' => '12.4M', 'label' => 'Lượt tiếp cận tự nhiên & trả phí'],
                ],
                'is_featured' => true,
                'featured_order' => 1,
                'sort_order' => 1,
                'cats' => ['branding', 'social'],
            ],
            [
                'slug' => 'kinetix-fintech',
                'client' => 'Kinetix Pay',
                'title' => 'Chiến lược tăng trưởng người dùng đa kênh & tối ưu chi phí thực chiến',
                'summary' => 'Xây dựng ma trận thử nghiệm sáng tạo và hệ thống đo lường giúp thu hút 48.500+ tài khoản doanh nghiệp vừa và nhỏ.',
                'image' => 'https://images.unsplash.com/photo-1556742504-16b083241fab?auto=format&fit=crop&w=1400&q=85',
                'background' => 'Kinetix Pay — nền tảng thanh toán thông minh dành cho doanh nghiệp vừa và nhỏ — mong muốn mở rộng tệp khách hàng doanh nghiệp tại TP.HCM và Hà Nội trong quý 3.',
                'challenge' => 'Chi phí thu hút một người dùng kích hoạt tài khoản tăng 40% do cạnh tranh đấu thầu từ khóa và thông điệp quảng cáo còn mang tính kỹ thuật.',
                'solution' => 'Chúng tôi xây dựng lại ma trận thử nghiệm sáng tạo theo từng ngành hàng, tích hợp trang đích chuyển đổi cao cùng hệ thống theo dõi đóng góp đa kênh theo thời gian thực trên Meta, Google Search & LinkedIn.',
                'kpis' => [
                    ['value' => '-34%', 'label' => 'Giảm chi phí mỗi lượt kích hoạt'],
                    ['value' => '48,500+', 'label' => 'Tài khoản doanh nghiệp đăng ký mới'],
                    ['value' => '4.6x', 'label' => 'Tỷ suất lợi nhuận trên chi phí quảng cáo'],
                ],
                'is_featured' => true,
                'featured_order' => 2,
                'sort_order' => 2,
                'cats' => ['performance'],
            ],
            [
                'slug' => 'aura-coffee',
                'client' => 'Aura Roastery',
                'title' => 'Hệ sinh thái video ngắn & cộng đồng yêu cà phê đặc sản',
                'summary' => 'Vận hành phòng sản xuất TikTok & Reels định kỳ, biến câu chuyện rang xay thủ công thành lưu lượng khách hàng thực.',
                'image' => 'https://images.unsplash.com/photo-1512034400317-de97d7d6c3ed?auto=format&fit=crop&w=1400&q=85',
                'background' => 'Aura Roastery sở hữu chuỗi 12 cửa hàng cà phê thủ công tại trung tâm và muốn chuyển hóa trải nghiệm tại điểm bán thành sức lan tỏa trên TikTok & Instagram Reels.',
                'challenge' => 'Nội dung trước đây thiên về chụp ảnh sản phẩm tĩnh, tỷ lệ lưu bài và tương tác tự nhiên thấp, chưa tạo được sự gắn kết với nhóm khách hàng văn phòng sáng tạo.',
                'solution' => 'Bee Agency thiết lập xưởng nội dung định kỳ hàng tháng, phát triển chuỗi video kể chuyện "Chuyện đằng sau mẻ rang" theo ngôn ngữ điện ảnh tối giản kết hợp chiến dịch trải nghiệm cộng đồng cuối tuần.',
                'kpis' => [
                    ['value' => '18.2M', 'label' => 'Lượt xem tự nhiên trên TikTok & Reels'],
                    ['value' => '+140%', 'label' => 'Lượt ghé cửa hàng từ mạng xã hội'],
                    ['value' => '8.7%', 'label' => 'Tỷ lệ tương tác trung bình'],
                ],
                'is_featured' => true,
                'featured_order' => 3,
                'sort_order' => 3,
                'cats' => ['social', 'production'],
            ],
            [
                'slug' => 'velo-mobility',
                'client' => 'Velo Urban Mobility',
                'title' => 'Phim thương hiệu & bộ nhận diện ra mắt xe điện đô thị thế hệ mới',
                'summary' => 'Sản xuất phim quảng cáo 60 giây, hình ảnh ngoài trời và chiến dịch báo chí công nghệ tạo bùng nổ đặt trước.',
                'image' => 'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?auto=format&fit=crop&w=1400&q=85',
                'background' => 'Velo ra mắt dòng xe đạp trợ lực điện thiết kế tối giản dành cho cư dân thành thị hiện đại và cần một chiến dịch tạo dấu ấn thị giác mạnh mẽ ngay từ ngày công bố.',
                'challenge' => 'Làm sao thể hiện tính công nghệ bền vững nhưng vẫn giữ được nét tinh tế, thời trang trong một phim quảng cáo kỹ thuật số ngắn 60 giây với ngân sách sản xuất tối ưu.',
                'solution' => 'Đội ngũ Sáng tạo & Sản xuất của Bee Agency thực hiện trọn gói từ ý tưởng chủ đạo, kịch bản phân cảnh, sản xuất hình ảnh ngoài trời đến phim 60 giây và cắt bản 15 giây tối ưu cho nền tảng số và màn hình ngoài trời.',
                'kpis' => [
                    ['value' => '2,400', 'label' => 'Đơn đặt trước trong 14 ngày'],
                    ['value' => '92%', 'label' => 'Tỷ lệ xem trọn vẹn video 15 giây'],
                    ['value' => '35+', 'label' => 'Tuyến báo chí & kênh công nghệ đưa tin'],
                ],
                'is_featured' => true,
                'featured_order' => 4,
                'sort_order' => 4,
                'cats' => ['production', 'branding'],
            ],
            [
                'slug' => 'nordic-living',
                'client' => 'Moda Living Space',
                'title' => 'Tái thiết kế trải nghiệm thương hiệu nội thất kiến trúc đương đại',
                'summary' => 'Bộ quy chuẩn thương hiệu biên tập, ấn phẩm số và chiến dịch tiếp cận giới kiến trúc sư & chủ đầu tư.',
                'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1400&q=85',
                'background' => 'Moda Living Space cung cấp giải pháp nội thất may đo cho căn hộ cao cấp, cần làm mới toàn bộ hệ thống nhận diện và bộ sưu tập trực tuyến để tiếp cận giới kiến trúc sư.',
                'challenge' => 'Hình ảnh cũ chưa truyền tải được sự tinh xảo của vật liệu và tỷ lệ không gian, khiến khách hàng doanh nghiệp và gia chủ khó cảm nhận giá trị thương hiệu.',
                'solution' => 'Xây dựng bộ quy chuẩn thương hiệu chuẩn biên tập, bộ ảnh kiến trúc theo bố cục lưới châu Âu và chiến dịch thu hút khách hàng tiềm năng nhắm đúng chủ đầu tư & kiến trúc sư nội thất.',
                'kpis' => [
                    ['value' => '+180%', 'label' => 'Yêu cầu tư vấn thiết kế chất lượng'],
                    ['value' => '2.9x', 'label' => 'Giá trị hợp đồng trung bình tăng trưởng'],
                    ['value' => '64%', 'label' => 'Tỷ lệ quay lại xem bộ sưu tập số'],
                ],
                'is_featured' => false,
                'featured_order' => 5,
                'sort_order' => 5,
                'cats' => ['branding'],
            ],
            [
                'slug' => 'pulse-tech',
                'client' => 'Pulse Workspace',
                'title' => 'Chiến dịch đa kênh thu hút 15.000+ thành viên không gian làm việc',
                'summary' => 'Phễu khách hàng đa điểm chạm Google Search, LinkedIn và tiếp thị lại động tại 3 chi nhánh mới.',
                'image' => 'https://images.unsplash.com/photo-1542744173-05336fcc7ad4?auto=format&fit=crop&w=1400&q=85',
                'background' => 'Hệ thống không gian làm việc chung Pulse mở rộng 3 chi nhánh mới và cần lấp đầy công suất văn phòng chia sẻ trong vòng 60 ngày.',
                'challenge' => 'Tệp khách hàng mục tiêu phân mảnh giữa người làm tự do, doanh nghiệp khởi nghiệp và các nhóm doanh nghiệp vệ tinh với hành vi tìm kiếm khác nhau.',
                'solution' => 'Thiết lập phễu khách hàng tiềm năng đa điểm chạm kết hợp tìm kiếm theo ý định trên Google, tiếp thị mục tiêu trên LinkedIn và chiến dịch tiếp thị lại động với ưu đãi tham quan trải nghiệm miễn phí.',
                'kpis' => [
                    ['value' => '94%', 'label' => 'Tỷ lệ lấp đầy sau 60 ngày khai trương'],
                    ['value' => '3,120', 'label' => 'Lượt đặt lịch tham quan không gian'],
                    ['value' => '-28%', 'label' => 'Chi phí mỗi khách hàng tiềm năng'],
                ],
                'is_featured' => false,
                'featured_order' => 6,
                'sort_order' => 6,
                'cats' => ['performance', 'social'],
            ],
        ];

        foreach ($projects as $projData) {
            $cats = $projData['cats'];
            unset($projData['cats']);
            $project = Project::updateOrCreate(['slug' => $projData['slug']], $projData + ['is_published' => true]);
            $project->categories()->sync(array_map(fn ($c) => $projCatMap[$c], $cats));
        }

        // 9. Article Categories & Articles
        $artCatMap = [];
        foreach ([
            ['slug' => 'tin-bee-agency', 'name' => 'Tin Bee Agency', 'sort_order' => 1],
            ['slug' => 'xu-huong-thi-truong', 'name' => 'Xu hướng Thị trường', 'sort_order' => 2],
            ['slug' => 'phan-tich-chien-dich', 'name' => 'Phân tích Chiến dịch', 'sort_order' => 3],
        ] as $idx => $cat) {
            $model = ArticleCategory::updateOrCreate(['slug' => $cat['slug']], $cat + ['is_active' => true]);
            $artCatMap[$cat['name']] = $model->id;
        }

        $articles = [
            [
                'slug' => 'attention-economics-2026',
                'category' => 'Xu hướng Thị trường',
                'published_label' => '28 Tháng 11, 2026',
                'published_at' => Carbon::create(2026, 11, 28, 9, 0, 0),
                'read_time' => '6 phút đọc',
                'is_featured' => true,
                'sort_order' => 1,
                'title' => 'Kinh tế học sự chú ý: Vì sao lượt hiển thị không còn là thước đo vàng trong tiếp thị hiện đại?',
                'excerpt' => 'Khi người tiêu dùng lướt qua hàng ngàn thông điệp mỗi ngày, chất lượng sự chú ý thực sự mới là yếu tố quyết định hiệu quả đầu tư truyền thông.',
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1400&q=85',
                'content' => '<p>Trong nhiều năm, các kế hoạch truyền thông thường xoay quanh câu hỏi: làm thế nào để mua được nhiều lượt hiển thị nhất với chi phí thấp nhất. Tuy nhiên, dữ liệu đo lường hành vi người dùng tại Việt Nam cho thấy phần lớn quảng cáo chỉ giữ được ánh nhìn chưa đầy 0.8 giây.</p><p>Tại Bee Agency, chúng tôi tiếp cận hoạch định truyền thông theo triết lý ưu tiên sự chú ý thực chất: đánh giá kênh và định dạng dựa trên thời gian tập trung thực tế, mức độ tương tác ngữ cảnh và khả năng gợi nhớ thương hiệu sau 7 ngày.</p><p>Khi kết hợp sáng tạo tinh gọn trong 2 giây đầu tiên với phân bổ ngân sách dựa trên dữ liệu chuyển đổi thực, các nhãn hàng không chỉ giảm lãng phí ngân sách mà còn xây dựng được tài sản thương hiệu bền vững.</p>',
            ],
            [
                'slug' => 'editorial-brand-identity',
                'category' => 'Phân tích Chiến dịch',
                'published_label' => '19 Tháng 11, 2026',
                'published_at' => Carbon::create(2026, 11, 19, 9, 0, 0),
                'read_time' => '5 phút đọc',
                'is_featured' => false,
                'sort_order' => 2,
                'title' => 'Giải mã chiến dịch Solara Botanics: Khi tối giản trở thành lợi thế cạnh tranh',
                'excerpt' => 'Cách chúng tôi tinh giản 70% yếu tố trang trí trên bao bì và nội dung số để tạo nên một ngôn ngữ thị giác không thể nhầm lẫn.',
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1200&q=85',
                'content' => '<p>Thị trường mỹ phẩm thường bị bão hòa bởi các thông điệp quá tải chi tiết. Khi bắt tay cùng Solara Botanics, quyết định táo bạo nhất là loại bỏ mọi chi tiết thừa để tập trung vào nghệ thuật chữ, khoảng trắng và chất liệu hình ảnh chân thực.</p><p>Kết quả cho thấy tỷ lệ nhấp vào quảng cáo tăng 1.9 lần và thời gian người dùng ở lại trang sản phẩm tăng từ 42 giây lên 2 phút 15 giây.</p>',
            ],
            [
                'slug' => 'bee-agency-studio-expansion',
                'category' => 'Tin Bee Agency',
                'published_label' => '11 Tháng 11, 2026',
                'published_at' => Carbon::create(2026, 11, 11, 9, 0, 0),
                'read_time' => '3 phút đọc',
                'is_featured' => false,
                'sort_order' => 3,
                'title' => 'Bee Agency mở rộng Studio sáng tạo tích hợp dữ liệu tại TP. Hồ Chí Minh',
                'excerpt' => 'Không gian làm việc mới kết nối trực tiếp đội ngũ Chiến lược, Sản xuất Sáng tạo và Quảng cáo Hiệu suất dưới một mái nhà.',
                'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=85',
                'content' => '<p>Nhằm rút ngắn chu kỳ từ ý tưởng sáng tạo đến tối ưu hiệu suất thực tế, Bee Agency chính thức đưa vào vận hành khu vực xưởng sản xuất và phòng nghiên cứu nội dung mới ngay tại trung tâm TP.HCM.</p><p>Mô hình tích hợp này cho phép các thương hiệu thử nghiệm hàng chục biến thể hình ảnh và video ngắn chỉ trong 72 giờ dựa trên phản hồi dữ liệu thực tế.</p>',
            ],
            [
                'slug' => 'short-form-storytelling-playbook',
                'category' => 'Xu hướng Thị trường',
                'published_label' => '02 Tháng 11, 2026',
                'published_at' => Carbon::create(2026, 11, 2, 9, 0, 0),
                'read_time' => '7 phút đọc',
                'is_featured' => false,
                'sort_order' => 4,
                'title' => 'Cấu trúc kể chuyện 15 giây: Thu hút Gen Z mà không cần chạy theo trào lưu ngắn hạn',
                'excerpt' => 'Những nguyên tắc giữ bản sắc thương hiệu nhất quán khi sản xuất nội dung cho TikTok, Reels và YouTube Shorts.',
                'image' => 'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?auto=format&fit=crop&w=1200&q=85',
                'content' => '<p>Bắt trào lưu giúp tăng lượt xem tức thời, nhưng chính cấu trúc kể chuyện có dấu ấn riêng mới tạo ra cộng đồng trung thành. Bài viết tổng hợp khung sản xuất 3 nhịp: điểm thu hút thị giác, giá trị cốt lõi và dấu ấn âm thanh nhận diện.</p>',
            ],
            [
                'slug' => 'kinetix-cac-optimization',
                'category' => 'Phân tích Chiến dịch',
                'published_label' => '24 Tháng 10, 2026',
                'published_at' => Carbon::create(2026, 10, 24, 9, 0, 0),
                'read_time' => '5 phút đọc',
                'is_featured' => false,
                'sort_order' => 5,
                'title' => 'Cách Kinetix Pay cắt giảm 34% chi phí thu hút khách hàng nhờ tái cấu trúc ma trận thử nghiệm sáng tạo',
                'excerpt' => 'Phân tích chi tiết cách phân nhóm thông điệp theo từng chân dung chủ doanh nghiệp vừa và nhỏ và tối ưu trang đích.',
                'image' => 'https://images.unsplash.com/photo-1556742504-16b083241fab?auto=format&fit=crop&w=1200&q=85',
                'content' => '<p>Thay vì chạy một thông điệp chung cho mọi ngành hàng, chúng tôi tách 6 kịch bản giá trị cho ẩm thực, bán lẻ thời trang và dịch vụ doanh nghiệp, giúp tăng gấp đôi tỷ lệ hoàn tất đăng ký.</p>',
            ],
            [
                'slug' => 'creative-director-perspective',
                'category' => 'Tin Bee Agency',
                'published_label' => '15 Tháng 10, 2026',
                'published_at' => Carbon::create(2026, 10, 15, 9, 0, 0),
                'read_time' => '4 phút đọc',
                'is_featured' => false,
                'sort_order' => 6,
                'title' => 'Bàn tròn sáng tạo: Giữ tâm trí cởi mở giữa kỷ nguyên trí tuệ nhân tạo & tự động hóa',
                'excerpt' => 'Công nghệ giúp tăng tốc quy trình sản xuất, nhưng thấu cảm văn hóa bản địa vẫn là hạt nhân không thể thay thế của người làm tiếp thị.',
                'image' => 'https://images.unsplash.com/photo-1603201667230-bd139210db18?auto=format&fit=crop&w=1200&q=85',
                'content' => '<p>Đội ngũ sáng tạo tại Bee Agency chia sẻ cách ứng dụng công cụ phân tích dữ liệu và trí tuệ nhân tạo vào giai đoạn nghiên cứu nhanh để dành nhiều thời gian hơn cho việc tinh chỉnh cảm xúc và chiều sâu câu chuyện.</p>',
            ],
            [
                'slug' => 'b2b-media-booking-guide',
                'category' => 'Xu hướng Thị trường',
                'published_label' => '06 Tháng 10, 2026',
                'published_at' => Carbon::create(2026, 10, 6, 9, 0, 0),
                'read_time' => '6 phút đọc',
                'is_featured' => false,
                'sort_order' => 7,
                'title' => 'Đặt lịch truyền thông thông minh cho nhãn hàng tầm trung: Phân bổ ngân sách 70-20-10',
                'excerpt' => 'Công thức cân bằng giữa kênh mang lại chuyển đổi tức thì, kênh mở rộng nhận biết và quỹ thử nghiệm định dạng mới.',
                'image' => 'https://images.unsplash.com/photo-1542744173-05336fcc7ad4?auto=format&fit=crop&w=1200&q=85',
                'content' => '<p>Không cần ngân sách khổng lồ để hiện diện đúng lúc. Mô hình 70-20-10 giúp doanh nghiệp bảo vệ dòng tiền ngắn hạn đồng thời nuôi dưỡng nhu cầu dài hạn.</p>',
            ],
            [
                'slug' => 'annual-agency-retreat-2026',
                'category' => 'Tin Bee Agency',
                'published_label' => '22 Tháng 09, 2026',
                'published_at' => Carbon::create(2026, 9, 22, 9, 0, 0),
                'read_time' => '3 phút đọc',
                'is_featured' => false,
                'sort_order' => 8,
                'title' => 'Hội thảo nội bộ Bee Agency 2026: Đồng bộ tư duy Chiến lược & Dữ liệu cho toàn đội ngũ',
                'excerpt' => 'Ba ngày làm việc chuyên sâu cùng các chuyên gia tăng trưởng để nâng chuẩn quy trình vận hành chiến dịch đa kênh.',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=85',
                'content' => '<p>Mỗi thành viên dù ở bộ phận sáng tạo hay truyền thông đều cùng ngồi lại trên một bảng số liệu chung để hiểu tác động thực sự của từng ý tưởng lên doanh thu của khách hàng.</p>',
            ],
            [
                'slug' => 'omni-channel-measurement',
                'category' => 'Phân tích Chiến dịch',
                'published_label' => '10 Tháng 09, 2026',
                'published_at' => Carbon::create(2026, 9, 10, 9, 0, 0),
                'read_time' => '5 phút đọc',
                'is_featured' => false,
                'sort_order' => 9,
                'title' => 'Đo lường đa điểm chạm cho ngành Bán lẻ & Không gian trải nghiệm',
                'excerpt' => 'Kết nối dữ liệu quảng cáo trực tuyến với lưu lượng khách đến cửa hàng thông qua mã ưu đãi và mã QR động.',
                'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1200&q=85',
                'content' => '<p>Bài học triển khai thực tế từ chiến dịch ra mắt 3 chi nhánh mới với tỷ lệ lấp đầy đạt 94% chỉ sau hai tháng.</p>',
            ],
        ];

        foreach ($articles as $artData) {
            $categoryName = $artData['category'];
            unset($artData['category']);
            Article::updateOrCreate(
                ['slug' => $artData['slug']],
                $artData + [
                    'category_id' => $artCatMap[$categoryName] ?? null,
                    'is_published' => true,
                ]
            );
        }

        // 10. Career Benefits
        if (CareerBenefit::count() === 0) {
            $benefits = [
                ['number_label' => '01', 'title' => 'Làm việc kết hợp linh hoạt', 'description' => 'Chủ động kết hợp làm việc tại văn phòng trung tâm và làm việc từ xa 2 ngày/tuần để tối ưu sự tập trung sáng tạo.', 'sort_order' => 1],
                ['number_label' => '02', 'title' => 'Ngân sách học tập hàng năm', 'description' => 'Tài trợ 100% chi phí khóa học chuyên môn, chứng chỉ Meta/Google và sách tham khảo cho mọi thành viên.', 'sort_order' => 2],
                ['number_label' => '03', 'title' => 'Thưởng theo hiệu suất dự án', 'description' => 'Lộ trình đánh giá minh bạch 6 tháng/lần cùng chính sách chia sẻ thưởng hiệu quả chiến dịch rõ ràng.', 'sort_order' => 3],
                ['number_label' => '04', 'title' => 'Bảo hiểm sức khỏe cao cấp', 'description' => 'Gói bảo hiểm chăm sóc sức khỏe toàn diện, khám tổng quát định kỳ và nghỉ phép sinh nhật có lương.', 'sort_order' => 4],
                ['number_label' => '05', 'title' => 'Thiết bị & Xưởng sáng tạo hiện đại', 'description' => 'Trang bị máy tính / màn hình đồ họa chuẩn màu, tài khoản công cụ thiết kế, dữ liệu và trí tuệ nhân tạo bản quyền.', 'sort_order' => 5],
                ['number_label' => '06', 'title' => 'Không gian mở, tôn trọng ý kiến', 'description' => 'Văn hóa phẳng không rào cản cấp bậc: ý tưởng tốt nhất luôn được lắng nghe bất kể thâm niên.', 'sort_order' => 6],
            ];
            foreach ($benefits as $b) {
                CareerBenefit::create($b + ['is_active' => true]);
            }
        }

        // 11. Departments & Job Postings
        $deptMap = [];
        foreach ([
            ['slug' => 'strategy', 'name' => 'Chiến lược & Quản trị', 'sort_order' => 1],
            ['slug' => 'creative', 'name' => 'Sáng tạo & Thiết kế', 'sort_order' => 2],
            ['slug' => 'performance', 'name' => 'Hiệu suất & Truyền thông', 'sort_order' => 3],
            ['slug' => 'production', 'name' => 'Sản xuất Nội dung', 'sort_order' => 4],
        ] as $dept) {
            $model = Department::updateOrCreate(['slug' => $dept['slug']], $dept + ['is_active' => true]);
            $deptMap[$dept['slug']] = $model->id;
        }

        if (JobPosting::count() === 0) {
            $jobs = [
                ['dept' => 'strategy', 'title' => 'Trưởng phòng Chiến lược Thương hiệu', 'meta_summary' => '3+ năm kinh nghiệm • Toàn thời gian / Kết hợp • TP. Hồ Chí Minh', 'sort_order' => 1],
                ['dept' => 'creative', 'title' => 'Giám đốc Nghệ thuật (Thiết kế Biên tập & Nhận diện Thương hiệu)', 'meta_summary' => '3+ năm kinh nghiệm • Toàn thời gian • TP. Hồ Chí Minh', 'sort_order' => 2],
                ['dept' => 'performance', 'title' => 'Chuyên viên Quảng cáo Hiệu suất', 'meta_summary' => '2+ năm kinh nghiệm • Toàn thời gian / Kết hợp • TP. Hồ Chí Minh', 'sort_order' => 3],
                ['dept' => 'creative', 'title' => 'Chuyên viên Biên tập & Chiến lược Nội dung Cấp cao', 'meta_summary' => '2–4 năm kinh nghiệm • Toàn thời gian / Kết hợp • TP. Hồ Chí Minh', 'sort_order' => 4],
                ['dept' => 'production', 'title' => 'Nhà sản xuất & Dựng phim Video Ngắn', 'meta_summary' => '1–3 năm kinh nghiệm • Toàn thời gian • TP. Hồ Chí Minh', 'sort_order' => 5],
                ['dept' => 'strategy', 'title' => 'Chuyên viên Điều phối Dự án Khách hàng', 'meta_summary' => '1–2 năm kinh nghiệm • Toàn thời gian • TP. Hồ Chí Minh', 'sort_order' => 6],
            ];
            foreach ($jobs as $job) {
                JobPosting::create([
                    'department_id' => $deptMap[$job['dept']] ?? null,
                    'title' => $job['title'],
                    'meta_summary' => $job['meta_summary'],
                    'is_active' => true,
                    'sort_order' => $job['sort_order'],
                ]);
            }
        }
    }
}

