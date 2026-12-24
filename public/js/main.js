/* ==========================================================================
   BEE AGENCY — CORE INTERACTIONS, DATA & PAGE CONTROLLERS
   ========================================================================== */

(() => {
  'use strict';

  /* ------------------------------------------------------------------------
     Case Studies Data (Projects Detail + Home Featured Cards)
     ------------------------------------------------------------------------ */
  const CASE_STUDIES = {
    'solara-skincare': {
      client: 'Solara Botanics',
      category: 'Thương hiệu & Chiến dịch Ra mắt',
      title: 'Tái định vị thương hiệu mỹ phẩm thuần chay cho thế hệ Gen Z',
      summary:
        'Chuẩn hóa nhận diện thị giác tối giản, chiến dịch "Rạng rỡ không ồn ào" và phễu thương mại điện tử trực tiếp.',
      image:
        'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1400&q=85',
      background:
        'Solara Botanics gia nhập thị trường mỹ phẩm Việt Nam đầy cạnh tranh với dòng sản phẩm chiết xuất tự nhiên, cần một bản sắc thị giác tối giản nhưng giàu sức bật để chinh phục phân khúc 20–32 tuổi.',
      challenge:
        'Thương hiệu thiếu sự đồng nhất giữa nhận diện bao bì, thông điệp truyền thông trên mạng xã hội và trang thương mại điện tử khiến tỷ lệ chuyển đổi ở phễu giữa bị chững lại.',
      solution:
        'Bee Agency tái cấu trúc kiến trúc thương hiệu, thiết kế hệ thống nhận diện mang hơi thở biên tập hiện đại, kết hợp chiến dịch truyền thông tích hợp "Tỏa sáng không ồn ào" cùng 45 nhà sáng tạo nội dung và phễu quảng cáo hiệu suất đa tầng.',
      kpis: [
        { value: '3.8x', label: 'Tỷ suất hoàn vốn (ROAS) trung bình 90 ngày đầu' },
        { value: '+215%', label: 'Tăng trưởng doanh thu bán lẻ trực tiếp' },
        { value: '12.4M', label: 'Lượt tiếp cận tự nhiên & trả phí' },
      ],
    },
    'kinetix-fintech': {
      client: 'Kinetix Pay',
      category: 'Quảng cáo Hiệu suất',
      title: 'Chiến lược tăng trưởng người dùng đa kênh & tối ưu chi phí thu hút khách hàng thực chiến',
      summary:
        'Xây dựng ma trận thử nghiệm sáng tạo và hệ thống đo lường giúp thu hút 48.500+ tài khoản doanh nghiệp vừa và nhỏ.',
      image:
        'https://images.unsplash.com/photo-1556742504-16b083241fab?auto=format&fit=crop&w=1400&q=85',
      background:
        'Kinetix Pay — nền tảng thanh toán thông minh dành cho doanh nghiệp vừa và nhỏ — mong muốn mở rộng tệp khách hàng doanh nghiệp tại TP.HCM và Hà Nội trong quý 3.',
      challenge:
        'Chi phí thu hút một người dùng kích hoạt tài khoản tăng 40% do cạnh tranh đấu thầu từ khóa và thông điệp quảng cáo còn mang tính kỹ thuật.',
      solution:
        'Chúng tôi xây dựng lại ma trận thử nghiệm sáng tạo theo từng ngành hàng, tích hợp trang đích chuyển đổi cao cùng hệ thống theo dõi đóng góp đa kênh theo thời gian thực trên Meta, Google Search & LinkedIn.',
      kpis: [
        { value: '-34%', label: 'Giảm chi phí mỗi lượt kích hoạt' },
        { value: '48,500+', label: 'Tài khoản doanh nghiệp đăng ký mới' },
        { value: '4.6x', label: 'Tỷ suất lợi nhuận trên chi phí quảng cáo' },
      ],
    },
    'aura-coffee': {
      client: 'Aura Roastery',
      category: 'Mạng xã hội & Nội dung',
      title: 'Hệ sinh thái nội dung video ngắn & cộng đồng yêu cà phê đặc sản',
      summary:
        'Vận hành phòng sản xuất TikTok & Reels định kỳ, biến câu chuyện rang xay thủ công thành lưu lượng khách hàng thực.',
      image:
        'https://images.unsplash.com/photo-1512034400317-de97d7d6c3ed?auto=format&fit=crop&w=1400&q=85',
      background:
        'Aura Roastery sở hữu chuỗi 12 cửa hàng cà phê thủ công tại trung tâm và muốn chuyển hóa trải nghiệm tại điểm bán thành sức lan tỏa trên TikTok & Instagram Reels.',
      challenge:
        'Nội dung trước đây thiên về chụp ảnh sản phẩm tĩnh, tỷ lệ lưu bài và tương tác tự nhiên thấp, chưa tạo được sự gắn kết với nhóm khách hàng văn phòng sáng tạo.',
      solution:
        'Bee Agency thiết lập xưởng nội dung định kỳ hàng tháng, phát triển chuỗi video kể chuyện "Chuyện đằng sau mẻ rang" theo ngôn ngữ điện ảnh tối giản kết hợp chiến dịch trải nghiệm cộng đồng cuối tuần.',
      kpis: [
        { value: '18.2M', label: 'Lượt xem tự nhiên trên TikTok & Reels' },
        { value: '+140%', label: 'Lượt ghé cửa hàng từ mạng xã hội' },
        { value: '8.7%', label: 'Tỷ lệ tương tác trung bình' },
      ],
    },
    'velo-mobility': {
      client: 'Velo Urban Mobility',
      category: 'Sản xuất Sáng tạo',
      title: 'Phim thương hiệu & bộ nhận diện ra mắt xe điện đô thị thế hệ mới',
      summary:
        'Sản xuất phim quảng cáo 60 giây, hình ảnh ngoài trời và chiến dịch báo chí công nghệ tạo bùng nổ đặt trước.',
      image:
        'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?auto=format&fit=crop&w=1400&q=85',
      background:
        'Velo ra mắt dòng xe đạp trợ lực điện thiết kế tối giản dành cho cư dân thành thị hiện đại và cần một chiến dịch tạo dấu ấn thị giác mạnh mẽ ngay từ ngày công bố.',
      challenge:
        'Làm sao thể hiện tính công nghệ bền vững nhưng vẫn giữ được nét tinh tế, thời trang trong một phim quảng cáo kỹ thuật số ngắn 60 giây với ngân sách sản xuất tối ưu.',
      solution:
        'Đội ngũ Sáng tạo & Sản xuất của Bee Agency thực hiện trọn gói từ ý tưởng chủ đạo, kịch bản phân cảnh, sản xuất hình ảnh ngoài trời đến phim 60 giây và cắt bản 15 giây tối ưu cho nền tảng số và màn hình ngoài trời.',
      kpis: [
        { value: '2,400', label: 'Đơn đặt trước trong 14 ngày' },
        { value: '92%', label: 'Tỷ lệ xem trọn vẹn video 15 giây' },
        { value: '35+', label: 'Tuyến báo chí & kênh công nghệ đưa tin' },
      ],
    },
    'nordic-living': {
      client: 'Moda Living Space',
      category: 'Thương hiệu',
      title: 'Tái thiết kế trải nghiệm thương hiệu nội thất kiến trúc đương đại',
      summary:
        'Bộ quy chuẩn thương hiệu biên tập, ấn phẩm số và chiến dịch tiếp cận giới kiến trúc sư & chủ đầu tư.',
      image:
        'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1400&q=85',
      background:
        'Moda Living Space cung cấp giải pháp nội thất may đo cho căn hộ cao cấp, cần làm mới toàn bộ hệ thống nhận diện và bộ sưu tập trực tuyến để tiếp cận giới kiến trúc sư.',
      challenge:
        'Hình ảnh cũ chưa truyền tải được sự tinh xảo của vật liệu và tỷ lệ không gian, khiến khách hàng doanh nghiệp và gia chủ khó cảm nhận giá trị thương hiệu.',
      solution:
        'Xây dựng bộ quy chuẩn thương hiệu chuẩn biên tập, bộ ảnh kiến trúc theo bố cục lưới châu Âu và chiến dịch thu hút khách hàng tiềm năng nhắm đúng chủ đầu tư & kiến trúc sư nội thất.',
      kpis: [
        { value: '+180%', label: 'Yêu cầu tư vấn thiết kế chất lượng' },
        { value: '2.9x', label: 'Giá trị hợp đồng trung bình tăng trưởng' },
        { value: '64%', label: 'Tỷ lệ quay lại xem bộ sưu tập số' },
      ],
    },
    'pulse-tech': {
      client: 'Pulse Workspace',
      category: 'Quảng cáo Hiệu suất',
      title: 'Chiến dịch đa kênh thu hút hơn 15.000 thành viên không gian làm việc',
      summary:
        'Phễu khách hàng đa điểm chạm Google Search, LinkedIn và tiếp thị lại động tại 3 chi nhánh mới.',
      image:
        'https://images.unsplash.com/photo-1542744173-05336fcc7ad4?auto=format&fit=crop&w=1400&q=85',
      background:
        'Hệ thống không gian làm việc chung Pulse mở rộng 3 chi nhánh mới và cần lấp đầy công suất văn phòng chia sẻ trong vòng 60 ngày.',
      challenge:
        'Tệp khách hàng mục tiêu phân mảnh giữa người làm tự do, doanh nghiệp khởi nghiệp và các nhóm doanh nghiệp vệ tinh với hành vi tìm kiếm khác nhau.',
      solution:
        'Thiết lập phễu khách hàng tiềm năng đa điểm chạm kết hợp tìm kiếm theo ý định trên Google, tiếp thị mục tiêu trên LinkedIn và chiến dịch tiếp thị lại động với ưu đãi tham quan trải nghiệm miễn phí.',
      kpis: [
        { value: '94%', label: 'Tỷ lệ lấp đầy sau 60 ngày khai trương' },
        { value: '3,120', label: 'Lượt đặt lịch tham quan không gian' },
        { value: '-28%', label: 'Chi phí mỗi khách hàng tiềm năng' },
      ],
    },
  };

  /* ------------------------------------------------------------------------
     News & Insights Data (news.html + Home Preview)
     ------------------------------------------------------------------------ */
  const NEWS_ARTICLES = [
    {
      id: 'attention-economics-2026',
      category: 'Xu hướng Thị trường',
      tag: 'Xu hướng Thị trường',
      date: '28 Tháng 11, 2026',
      readTime: '6 phút đọc',
      featured: true,
      title: 'Kinh tế học sự chú ý: Vì sao lượt hiển thị không còn là thước đo vàng trong tiếp thị hiện đại?',
      excerpt:
        'Khi người tiêu dùng lướt qua hàng ngàn thông điệp mỗi ngày, chất lượng sự chú ý thực sự mới là yếu tố quyết định hiệu quả đầu tư truyền thông.',
      image:
        'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1400&q=85',
      body: [
        'Trong nhiều năm, các kế hoạch truyền thông thường xoay quanh câu hỏi: làm thế nào để mua được nhiều lượt hiển thị nhất với chi phí thấp nhất. Tuy nhiên, dữ liệu đo lường hành vi người dùng tại Việt Nam cho thấy phần lớn quảng cáo chỉ giữ được ánh nhìn chưa đầy 0.8 giây.',
        'Tại Bee Agency, chúng tôi tiếp cận hoạch định truyền thông theo triết lý ưu tiên sự chú ý thực chất: đánh giá kênh và định dạng dựa trên thời gian tập trung thực tế, mức độ tương tác ngữ cảnh và khả năng gợi nhớ thương hiệu sau 7 ngày.',
        'Khi kết hợp sáng tạo tinh gọn trong 2 giây đầu tiên với phân bổ ngân sách dựa trên dữ liệu chuyển đổi thực, các nhãn hàng không chỉ giảm lãng phí ngân sách mà còn xây dựng được tài sản thương hiệu bền vững.',
      ],
    },
    {
      id: 'editorial-brand-identity',
      category: 'Phân tích Chiến dịch',
      tag: 'Phân tích Chiến dịch',
      date: '19 Tháng 11, 2026',
      readTime: '5 phút đọc',
      featured: false,
      title: 'Giải mã chiến dịch Solara Botanics: Khi tối giản trở thành lợi thế cạnh tranh',
      excerpt:
        'Cách chúng tôi tinh giản 70% yếu tố trang trí trên bao bì và nội dung số để tạo nên một ngôn ngữ thị giác không thể nhầm lẫn.',
      image:
        'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1200&q=85',
      body: [
        'Thị trường mỹ phẩm thường bị bão hòa bởi các thông điệp quá tải chi tiết. Khi bắt tay cùng Solara Botanics, quyết định táo bạo nhất là loại bỏ mọi chi tiết thừa để tập trung vào nghệ thuật chữ, khoảng trắng và chất liệu hình ảnh chân thực.',
        'Kết quả cho thấy tỷ lệ nhấp vào quảng cáo tăng 1.9 lần và thời gian người dùng ở lại trang sản phẩm tăng từ 42 giây lên 2 phút 15 giây.',
      ],
    },
    {
      id: 'bee-agency-studio-expansion',
      category: 'Tin Bee Agency',
      tag: 'Tin Bee Agency',
      date: '11 Tháng 11, 2026',
      readTime: '3 phút đọc',
      featured: false,
      title: 'Bee Agency mở rộng Studio sáng tạo tích hợp dữ liệu tại TP. Hồ Chí Minh',
      excerpt:
        'Không gian làm việc mới kết nối trực tiếp đội ngũ Chiến lược, Sản xuất Sáng tạo và Quảng cáo Hiệu suất dưới một mái nhà.',
      image:
        'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=85',
      body: [
        'Nhằm rút ngắn chu kỳ từ ý tưởng sáng tạo đến tối ưu hiệu suất thực tế, Bee Agency chính thức đưa vào vận hành khu vực xưởng sản xuất và phòng nghiên cứu nội dung mới ngay tại trung tâm TP.HCM.',
        'Mô hình tích hợp này cho phép các thương hiệu thử nghiệm hàng chục biến thể hình ảnh và video ngắn chỉ trong 72 giờ dựa trên phản hồi dữ liệu thực tế.',
      ],
    },
    {
      id: 'short-form-storytelling-playbook',
      category: 'Xu hướng Thị trường',
      tag: 'Xu hướng Thị trường',
      date: '02 Tháng 11, 2026',
      readTime: '7 phút đọc',
      featured: false,
      title: 'Cấu trúc kể chuyện 15 giây: Thu hút Gen Z mà không cần chạy theo trào lưu ngắn hạn',
      excerpt:
        'Những nguyên tắc giữ bản sắc thương hiệu nhất quán khi sản xuất nội dung cho TikTok, Reels và YouTube Shorts.',
      image:
        'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?auto=format&fit=crop&w=1200&q=85',
      body: [
        'Bắt trào lưu giúp tăng lượt xem tức thời, nhưng chính cấu trúc kể chuyện có dấu ấn riêng mới tạo ra cộng đồng trung thành. Bài viết tổng hợp khung sản xuất 3 nhịp: điểm thu hút thị giác, giá trị cốt lõi và dấu ấn âm thanh nhận diện.',
      ],
    },
    {
      id: 'kinetix-cac-optimization',
      category: 'Phân tích Chiến dịch',
      tag: 'Phân tích Chiến dịch',
      date: '24 Tháng 10, 2026',
      readTime: '5 phút đọc',
      featured: false,
      title: 'Cách Kinetix Pay cắt giảm 34% chi phí thu hút khách hàng nhờ tái cấu trúc ma trận thử nghiệm sáng tạo',
      excerpt:
        'Phân tích chi tiết cách phân nhóm thông điệp theo từng chân dung chủ doanh nghiệp vừa và nhỏ và tối ưu trang đích.',
      image:
        'https://images.unsplash.com/photo-1556742504-16b083241fab?auto=format&fit=crop&w=1200&q=85',
      body: [
        'Thay vì chạy một thông điệp chung cho mọi ngành hàng, chúng tôi tách 6 kịch bản giá trị cho ẩm thực, bán lẻ thời trang và dịch vụ doanh nghiệp, giúp tăng gấp đôi tỷ lệ hoàn tất đăng ký.',
      ],
    },
    {
      id: 'creative-director-perspective',
      category: 'Tin Bee Agency',
      tag: 'Tin Bee Agency',
      date: '15 Tháng 10, 2026',
      readTime: '4 phút đọc',
      featured: false,
      title: 'Bàn tròn sáng tạo: Giữ tâm trí cởi mở giữa kỷ nguyên trí tuệ nhân tạo & tự động hóa',
      excerpt:
        'Công nghệ giúp tăng tốc quy trình sản xuất, nhưng thấu cảm văn hóa bản địa vẫn là hạt nhân không thể thay thế của người làm tiếp thị.',
      image:
        'https://images.unsplash.com/photo-1603201667230-bd139210db18?auto=format&fit=crop&w=1200&q=85',
      body: [
        'Đội ngũ sáng tạo tại Bee Agency chia sẻ cách ứng dụng công cụ phân tích dữ liệu và trí tuệ nhân tạo vào giai đoạn nghiên cứu nhanh để dành nhiều thời gian hơn cho việc tinh chỉnh cảm xúc và chiều sâu câu chuyện.',
      ],
    },
    {
      id: 'b2b-media-booking-guide',
      category: 'Xu hướng Thị trường',
      tag: 'Xu hướng Thị trường',
      date: '06 Tháng 10, 2026',
      readTime: '6 phút đọc',
      featured: false,
      title: 'Đặt lịch truyền thông thông minh cho nhãn hàng tầm trung: Phân bổ ngân sách 70-20-10',
      excerpt:
        'Công thức cân bằng giữa kênh mang lại chuyển đổi tức thì, kênh mở rộng nhận biết và quỹ thử nghiệm định dạng mới.',
      image:
        'https://images.unsplash.com/photo-1542744173-05336fcc7ad4?auto=format&fit=crop&w=1200&q=85',
      body: [
        'Không cần ngân sách khổng lồ để hiện diện đúng lúc. Mô hình 70-20-10 giúp doanh nghiệp bảo vệ dòng tiền ngắn hạn đồng thời nuôi dưỡng nhu cầu dài hạn.',
      ],
    },
    {
      id: 'annual-agency-retreat-2026',
      category: 'Tin Bee Agency',
      tag: 'Tin Bee Agency',
      date: '22 Tháng 09, 2026',
      readTime: '3 phút đọc',
      featured: false,
      title: 'Hội thảo nội bộ Bee Agency 2026: Đồng bộ tư duy Chiến lược & Dữ liệu cho toàn đội ngũ',
      excerpt:
        'Ba ngày làm việc chuyên sâu cùng các chuyên gia tăng trưởng để nâng chuẩn quy trình vận hành chiến dịch đa kênh.',
      image:
        'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=85',
      body: [
        'Mỗi thành viên dù ở bộ phận sáng tạo hay truyền thông đều cùng ngồi lại trên một bảng số liệu chung để hiểu tác động thực sự của từng ý tưởng lên doanh thu của khách hàng.',
      ],
    },
    {
      id: 'omni-channel-measurement',
      category: 'Phân tích Chiến dịch',
      tag: 'Phân tích Chiến dịch',
      date: '10 Tháng 09, 2026',
      readTime: '5 phút đọc',
      featured: false,
      title: 'Đo lường đa điểm chạm cho ngành Bán lẻ & Không gian trải nghiệm',
      excerpt:
        'Kết nối dữ liệu quảng cáo trực tuyến với lưu lượng khách đến cửa hàng thông qua mã ưu đãi và mã QR động.',
      image:
        'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1200&q=85',
      body: [
        'Bài học triển khai thực tế từ chiến dịch ra mắt 3 chi nhánh mới với tỷ lệ lấp đầy đạt 94% chỉ sau hai tháng.',
      ],
    },
  ];

  /* ------------------------------------------------------------------------
     1. Sticky Header on Scroll (> 60px)
     ------------------------------------------------------------------------ */
  function initStickyHeader() {
    const header = document.querySelector('.site-header');
    if (!header) return;

    const onScroll = () => {
      header.classList.toggle('is-scrolled', window.scrollY > 60);
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ------------------------------------------------------------------------
     2. Mobile Fullscreen Drawer Menu
     ------------------------------------------------------------------------ */
  function initMobileDrawer() {
    const toggle = document.querySelector('.mobile-menu-toggle');
    const drawer = document.querySelector('.mobile-drawer');
    if (!toggle || !drawer) return;

    const closeDrawer = () => {
      toggle.classList.remove('is-open');
      drawer.classList.remove('is-open');
      document.body.classList.remove('drawer-open');
      toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', () => {
      const opening = !drawer.classList.contains('is-open');
      toggle.classList.toggle('is-open', opening);
      drawer.classList.toggle('is-open', opening);
      document.body.classList.toggle('drawer-open', opening);
      toggle.setAttribute('aria-expanded', String(opening));
    });

    drawer.querySelectorAll('a, button').forEach((item) => {
      item.addEventListener('click', closeDrawer);
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && drawer.classList.contains('is-open')) {
        closeDrawer();
      }
    });
  }

  /* ------------------------------------------------------------------------
     Shared Pagination Builder & Horizontal Sliding Carousel
     ------------------------------------------------------------------------ */
  function buildPaginationHtml(currentPage, totalPages) {
    const arrowLeftSvg =
      '<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M13 8H3m0 0 4-4M3 8l4 4" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    const arrowRightSvg =
      '<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10m0 0L9 4m4 4-4 4" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/></svg>';

    let html = `
      <button type="button" class="page-num-btn" data-page="${currentPage - 1}" ${
      currentPage === 1 ? 'disabled' : ''
    } aria-label="Trang trước">${arrowLeftSvg}</button>
    `;

    for (let i = 1; i <= totalPages; i += 1) {
      html += `
        <button type="button" class="page-num-btn ${
          i === currentPage ? 'is-active' : ''
        }" data-page="${i}">${i}</button>
      `;
    }

    html += `
      <button type="button" class="page-num-btn" data-page="${currentPage + 1}" ${
      currentPage === totalPages ? 'disabled' : ''
    } aria-label="Trang sau">${arrowRightSvg}</button>
    `;

    return html;
  }

  function bindRelatedCarousel(trackEl) {
    if (!trackEl) return;
    const stage = trackEl.closest('[data-related-carousel]');
    if (!stage) return;

    const prevBtn = stage.querySelector('[data-related-prev]');
    const nextBtn = stage.querySelector('[data-related-next]');
    const cards = trackEl.children;
    if (!cards.length) return;

    let offset = 0;

    const getVisibleCount = () => {
      const val = parseInt(
        window.getComputedStyle(trackEl).getPropertyValue('--visible-cards'),
        10
      );
      return Number.isFinite(val) && val > 0 ? val : 1;
    };

    const syncTrack = () => {
      const visible = getVisibleCount();
      const maxOffset = Math.max(0, cards.length - visible);
      if (offset > maxOffset) offset = maxOffset;

      const cardWidth = cards[0].getBoundingClientRect().width;
      const gap = parseFloat(window.getComputedStyle(trackEl).columnGap) || 0;
      const shiftX = offset * (cardWidth + gap);
      trackEl.style.transform = `translate3d(${-shiftX.toFixed(2)}px, 0, 0)`;
    };

    if (prevBtn) {
      prevBtn.addEventListener('click', () => {
        const maxOffset = Math.max(0, cards.length - getVisibleCount());
        if (maxOffset === 0) return;
        offset = offset > 0 ? offset - 1 : maxOffset;
        syncTrack();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', () => {
        const maxOffset = Math.max(0, cards.length - getVisibleCount());
        if (maxOffset === 0) return;
        offset = offset < maxOffset ? offset + 1 : 0;
        syncTrack();
      });
    }

    window.addEventListener('resize', syncTrack);
    syncTrack();
  }

  const getDetailUrl = (baseAttr, fallbackHtml, id) => {
    const base = document.body ? document.body.dataset[baseAttr] : '';
    return base
      ? `${base.replace(/\/+$/, '')}/${encodeURIComponent(id)}`
      : `${fallbackHtml}?id=${encodeURIComponent(id)}`;
  };

  /* ------------------------------------------------------------------------
     3. Project Navigation & Detail Page
     ------------------------------------------------------------------------ */
  function initProjectController() {
    const navigateToProject = (id) => {
      if (!CASE_STUDIES[id]) return;
      window.location.href = getDetailUrl('projectBaseUrl', 'project-detail.html', id);
    };

    document.querySelectorAll('[data-project-id]').forEach((el) => {
      if (!el.hasAttribute('tabindex')) el.setAttribute('tabindex', '0');
      if (!el.hasAttribute('role')) el.setAttribute('role', 'link');
    });

    document.addEventListener('click', (event) => {
      if (event.target.closest('a, button')) return;
      const card = event.target.closest('[data-project-id]');
      if (!card) return;
      navigateToProject(card.getAttribute('data-project-id'));
    });

    document.addEventListener('keydown', (event) => {
      if (event.key !== 'Enter' && event.key !== ' ') return;
      const card = event.target.closest('[data-project-id]');
      if (!card) return;
      event.preventDefault();
      navigateToProject(card.getAttribute('data-project-id'));
    });

    const projectsGrid = document.getElementById('projectsGrid');
    const projectsPagination = document.getElementById('projectsPagination');
    if (projectsGrid && projectsPagination) {
      const cards = Array.from(projectsGrid.querySelectorAll('.case-card'));
      const perPage = 4;
      const totalPages = Math.max(1, Math.ceil(cards.length / perPage));
      let currentPage = 1;

      const renderProjectsPage = (animateIn = false) => {
        const start = (currentPage - 1) * perPage;
        const end = start + perPage;

        cards.forEach((card, idx) => {
          const visible = idx >= start && idx < end;
          card.classList.toggle('is-hidden-paged', !visible);
          card.classList.remove('is-paged-in');

          if (visible && animateIn) {
            card.style.setProperty('--card-i', String(idx - start));
            card.classList.add('is-revealed', 'is-paged-in');
            const curtain = card.querySelector('.curtain-reveal');
            if (curtain) curtain.classList.add('is-revealed');
          }
        });

        projectsPagination.innerHTML = buildPaginationHtml(currentPage, totalPages);
      };

      projectsPagination.addEventListener('click', (event) => {
        const btn = event.target.closest('[data-page]');
        if (!btn || btn.disabled) return;
        currentPage = parseInt(btn.getAttribute('data-page'), 10);
        renderProjectsPage(true);
        const section = document.getElementById('projectsSection') || projectsGrid;
        section.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });

      renderProjectsPage(false);
    }

    const detailRoot = document.getElementById('projectDetailPage');
    if (!detailRoot) return;

    const params = new URLSearchParams(window.location.search);
    const requestedId = detailRoot.getAttribute('data-project-id') || params.get('id');
    const activeId = requestedId && CASE_STUDIES[requestedId] ? requestedId : 'solara-skincare';
    const data = CASE_STUDIES[activeId];

    document.title = `${data.title} — ${data.client} | Bee Agency`;

    const setEl = (sel, text) => {
      const el = detailRoot.querySelector(sel);
      if (el) el.textContent = text;
    };

    setEl('[data-pd-title]', data.title);
    setEl('[data-pd-background]', data.background);
    setEl('[data-pd-challenge]', data.challenge);
    setEl('[data-pd-solution]', data.solution);

    const img = detailRoot.querySelector('[data-pd-image]');
    if (img) {
      img.src = data.image;
      img.alt = `${data.client} — ${data.title}`;
    }

    const relatedGrid = document.getElementById('relatedProjectsGrid');
    if (relatedGrid) {
      const relatedEntries = Object.entries(CASE_STUDIES).filter(([key]) => key !== activeId);

      relatedGrid.innerHTML = relatedEntries
        .map(
          ([key, item]) => `
          <a href="${getDetailUrl('projectBaseUrl', 'project-detail.html', key)}" class="case-card" data-cursor="view">
            <div class="case-card-media parallax-frame">
              <img src="${item.image}" alt="${item.client}" loading="lazy">
            </div>
            <div class="case-card-body">
              <h3 class="case-card-title">${item.title}</h3>
              <p class="case-card-summary">${item.summary}</p>
            </div>
          </a>
        `
        )
        .join('');

      bindRelatedCarousel(relatedGrid);
    }
  }

  function initSmoothFilterGroup(containerSelector, countSelector) {
    const filterBars = document.querySelectorAll(containerSelector);
    if (!filterBars.length) return;

    filterBars.forEach((bar) => {
      const targetGridId = bar.getAttribute('data-filter-target');
      const grid = document.getElementById(targetGridId);
      if (!grid) return;

      const buttons = bar.querySelectorAll('.filter-btn');
      const items = Array.from(grid.querySelectorAll('.filter-item'));
      const countEl = countSelector ? document.querySelector(countSelector) : null;

      buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
          const category = btn.getAttribute('data-filter');
          buttons.forEach((b) => b.classList.remove('is-active'));
          btn.classList.add('is-active');

          let visibleCount = 0;

          items.forEach((item) => {
            const itemCats = (item.getAttribute('data-category') || '').split(',');
            const matches = category === 'all' || itemCats.includes(category);

            if (!matches) {
              item.classList.add('is-filtering-out');
              window.setTimeout(() => {
                if (item.classList.contains('is-filtering-out')) {
                  item.classList.add('is-hidden-filtered');
                }
              }, 260);
            } else {
              visibleCount += 1;
              item.classList.remove('is-hidden-filtered');
              window.requestAnimationFrame(() => {
                item.classList.remove('is-filtering-out');
              });
            }
          });

          if (countEl) {
            countEl.textContent = `${visibleCount} kết quả phù hợp`;
          }
        });
      });
    });
  }

  /* ------------------------------------------------------------------------
     4. Services Accordion (services.html)
     ------------------------------------------------------------------------ */
  function initServicesAccordion() {
    const accordion = document.querySelector('.services-accordion');
    if (!accordion) return;

    const items = accordion.querySelectorAll('.service-item');
    items.forEach((item) => {
      const trigger = item.querySelector('.service-trigger');
      if (!trigger) return;

      trigger.addEventListener('click', () => {
        const isOpen = item.classList.contains('is-open');
        items.forEach((other) => {
          other.classList.remove('is-open');
          const otherTrigger = other.querySelector('.service-trigger');
          if (otherTrigger) otherTrigger.setAttribute('aria-expanded', 'false');
        });

        if (!isOpen) {
          item.classList.add('is-open');
          trigger.setAttribute('aria-expanded', 'true');
        }
      });
    });
  }

  /* ------------------------------------------------------------------------
     5. News Filter, Pagination & Article Detail Page (news.html / article-detail.html)
     ------------------------------------------------------------------------ */
  function initNewsController() {
    const grid = document.getElementById('newsGrid');
    const pagination = document.getElementById('newsPagination');
    const filterBar = document.querySelector('[data-news-filter]');
    const detailRoot = document.getElementById('articleDetailPage');

    let activeCategory = 'all';
    let currentPage = 1;
    const perPage = 6;

    const navigateToArticle = (articleId) => {
      const exists = NEWS_ARTICLES.some((a) => a.id === articleId);
      if (!exists) return;
      window.location.href = getDetailUrl('articleBaseUrl', 'article-detail.html', articleId);
    };

    document.querySelectorAll('[data-article-id]').forEach((el) => {
      if (!el.hasAttribute('tabindex')) el.setAttribute('tabindex', '0');
      if (!el.hasAttribute('role')) el.setAttribute('role', 'link');
    });

    document.addEventListener('click', (event) => {
      if (event.target.closest('a, button')) return;
      const trigger = event.target.closest('[data-article-id]');
      if (trigger) {
        navigateToArticle(trigger.getAttribute('data-article-id'));
      }
    });

    document.addEventListener('keydown', (event) => {
      if (event.key !== 'Enter' && event.key !== ' ') return;
      const trigger = event.target.closest('[data-article-id]');
      if (!trigger) return;
      event.preventDefault();
      navigateToArticle(trigger.getAttribute('data-article-id'));
    });

    if (detailRoot) {
      const params = new URLSearchParams(window.location.search);
      const requestedId = detailRoot.getAttribute('data-article-id') || params.get('id');
      const article =
        NEWS_ARTICLES.find((a) => a.id === requestedId) || NEWS_ARTICLES[0];

      document.title = `${article.title} | Bee Agency`;

      const setTxt = (sel, val) => {
        const el = detailRoot.querySelector(sel);
        if (el) el.textContent = val;
      };

      setTxt('[data-ad-date]', article.date);
      setTxt('[data-ad-title]', article.title);
      setTxt('[data-ad-excerpt]', article.excerpt);

      const img = detailRoot.querySelector('[data-ad-image]');
      if (img) {
        img.src = article.image;
        img.alt = article.title;
      }

      const bodyEl = detailRoot.querySelector('[data-ad-body]');
      if (bodyEl) {
        bodyEl.innerHTML = article.body.map((p) => `<p>${p}</p>`).join('');
      }

      const relatedGrid = document.getElementById('relatedArticlesGrid');
      if (relatedGrid) {
        const related = NEWS_ARTICLES.filter((a) => a.id !== article.id);
        relatedGrid.innerHTML = related
          .map(
            (item) => `
            <a href="${getDetailUrl('articleBaseUrl', 'article-detail.html', item.id)}" class="article-card" data-cursor="explore">
              <div class="article-card-media">
                <img src="${item.image}" alt="${item.title}" loading="lazy">
              </div>
              <div class="article-meta-line">
                <span>${item.date}</span>
              </div>
              <h3 class="article-card-title">${item.title}</h3>
              <p class="article-card-excerpt">${item.excerpt}</p>
            </a>
          `
          )
          .join('');

        bindRelatedCarousel(relatedGrid);
      }
    }

    if (!grid || !pagination) return;

    const renderNews = () => {
      const nonFeatured = NEWS_ARTICLES.filter((a) => !a.featured);
      const filtered =
        activeCategory === 'all'
          ? nonFeatured
          : NEWS_ARTICLES.filter((a) => a.category === activeCategory);

      const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
      if (currentPage > totalPages) currentPage = 1;

      const start = (currentPage - 1) * perPage;
      const pageItems = filtered.slice(start, start + perPage);

      grid.innerHTML = pageItems
        .map(
          (item, idx) => `
          <article class="article-card filter-item" style="--card-i: ${idx}" data-article-id="${item.id}" data-cursor="explore" tabindex="0" role="link">
            <div class="article-card-media">
              <!-- [IMAGE PLACEHOLDER]: Replace with actual article cover image -->
              <img src="${item.image}" alt="${item.title}" loading="lazy">
            </div>
            <div class="article-meta-line">
              <span>${item.date}</span>
            </div>
            <h3 class="article-card-title">${item.title}</h3>
            <p class="article-card-excerpt">${item.excerpt}</p>
          </article>
        `
        )
        .join('');

      pagination.innerHTML = buildPaginationHtml(currentPage, totalPages);
    };

    if (filterBar) {
      filterBar.querySelectorAll('.filter-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          filterBar.querySelectorAll('.filter-btn').forEach((b) => b.classList.remove('is-active'));
          btn.classList.add('is-active');
          activeCategory = btn.getAttribute('data-filter') || 'all';
          currentPage = 1;
          renderNews();
        });
      });
    }

    pagination.addEventListener('click', (event) => {
      const btn = event.target.closest('[data-page]');
      if (!btn || btn.disabled) return;
      currentPage = parseInt(btn.getAttribute('data-page'), 10);
      renderNews();
      grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    renderNews();
  }

  /* ------------------------------------------------------------------------
     6. Careers Application Modal & Global Consultation Form
     ------------------------------------------------------------------------ */
  function initFormsAndModals() {
    const applyModalEl = document.getElementById('applyModal');
    if (applyModalEl && typeof bootstrap !== 'undefined') {
      const applyModal = new bootstrap.Modal(applyModalEl);
      const roleInput = document.getElementById('applyRoleInput');
      const roleTitleEl = document.getElementById('applyRoleTitle');
      const applyForm = document.getElementById('applyForm');
      const applyFeedback = document.getElementById('applyFeedback');

      document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-apply-role]');
        if (!trigger) return;

        const role = trigger.getAttribute('data-apply-role') || 'Ứng viên tự do';
        if (roleInput) roleInput.value = role;
        if (roleTitleEl) roleTitleEl.textContent = role;
        if (applyFeedback) applyFeedback.classList.remove('is-visible');
        if (applyForm) applyForm.reset();
        if (roleInput) roleInput.value = role;
        applyModal.show();
      });

      if (applyForm) {
        applyForm.addEventListener('submit', (event) => {
          event.preventDefault();
          if (!applyForm.checkValidity()) {
            applyForm.reportValidity();
            return;
          }
          if (applyFeedback) {
            applyFeedback.classList.add('is-visible');
          }
          applyForm.reset();
        });
      }
    }

    const consultForm = document.getElementById('consultationForm');
    const consultFeedback = document.getElementById('consultationFeedback');
    if (consultForm) {
      consultForm.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!consultForm.checkValidity()) {
          consultForm.reportValidity();
          return;
        }
        if (consultFeedback) {
          consultFeedback.classList.add('is-visible');
        }
        consultForm.reset();
      });
    }
  }

  /* ------------------------------------------------------------------------
     7. Stacked Projects Deck Carousel (index.html)
     ------------------------------------------------------------------------ */
  function initProjectsDeck() {
    const stage = document.querySelector('[data-projects-deck]');
    if (!stage) return;

    const cards = Array.from(stage.querySelectorAll('.deck-card'));
    const prevBtn = stage.querySelector('[data-deck-prev]');
    const nextBtn = stage.querySelector('[data-deck-next]');
    const counterEl = stage.querySelector('[data-deck-counter]');
    if (!cards.length) return;

    const total = cards.length;
    let activeIndex = 0;
    let locked = false;

    const syncPositions = () => {
      cards.forEach((card, idx) => {
        const pos = (idx - activeIndex + total) % total;
        card.setAttribute('data-stack-pos', String(pos));
      });
      if (counterEl) {
        counterEl.textContent = `${activeIndex + 1} / ${total}`;
      }
    };

    const goNext = () => {
      if (locked) return;
      locked = true;
      const outgoing = cards[activeIndex];
      const nextIndex = (activeIndex + 1) % total;

      // Step 1: Dip front card forward slightly while rising cards prepare
      outgoing.classList.add('is-flipping-back');

      window.setTimeout(() => {
        // Step 2: Send outgoing card behind to bottom slot & elevate next card
        activeIndex = nextIndex;
        outgoing.classList.remove('is-flipping-back');
        syncPositions();

        window.setTimeout(() => {
          locked = false;
        }, 320);
      }, 170);
    };

    const goPrev = () => {
      if (locked) return;
      locked = true;
      const prevIndex = (activeIndex - 1 + total) % total;
      const incoming = cards[prevIndex];

      // Step 1: Swing bottom card slightly out from behind
      incoming.classList.add('is-flipping-front');

      window.setTimeout(() => {
        // Step 2: Bring incoming card cleanly to top & step others down
        activeIndex = prevIndex;
        incoming.classList.remove('is-flipping-front');
        syncPositions();

        window.setTimeout(() => {
          locked = false;
        }, 320);
      }, 150);
    };

    if (nextBtn) nextBtn.addEventListener('click', goNext);
    if (prevBtn) prevBtn.addEventListener('click', goPrev);

    syncPositions();
  }

  /* ------------------------------------------------------------------------
     Initialize Core Site Scripts
     ------------------------------------------------------------------------ */
  document.addEventListener('DOMContentLoaded', () => {
    initStickyHeader();
    initMobileDrawer();
    initProjectController();
    initSmoothFilterGroup('[data-filter-bar]', '[data-filter-count]');
    initServicesAccordion();
    initNewsController();
    initFormsAndModals();
    initProjectsDeck();
  });
})();

