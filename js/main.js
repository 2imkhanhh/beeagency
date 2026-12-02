/* ==========================================================================
   BEE AGENCY — CORE INTERACTIONS, DATA & PAGE CONTROLLERS
   ========================================================================== */

(() => {
  'use strict';

  /* ------------------------------------------------------------------------
     Case Studies Data (Projects Modal + Home Featured Cards)
     ------------------------------------------------------------------------ */
  const CASE_STUDIES = {
    'solara-skincare': {
      client: 'Solara Botanics',
      category: 'Branding & Launch Campaign',
      title: 'Tái định vị thương hiệu mỹ phẩm thuần chay cho thế hệ Gen Z',
      image:
        'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1400&q=85',
      background:
        'Solara Botanics gia nhập thị trường mỹ phẩm Việt Nam đầy cạnh tranh với dòng sản phẩm chiết xuất tự nhiên, cần một bản sắc thị giác tối giản nhưng giàu sức bật để chinh phục phân khúc 20–32 tuổi.',
      challenge:
        'Thương hiệu thiếu sự đồng nhất giữa nhận diện bao bì, thông điệp truyền thông trên mạng xã hội và trang thương mại điện tử khiến tỷ lệ chuyển đổi ở phễu giữa bị chững lại.',
      solution:
        'Bee Agency tái cấu trúc Brand Architecture, thiết kế Visual Identity mang hơi thở biên tập hiện đại, kết hợp chiến dịch IMC "Glow Without Noise" cùng 45 Micro-KOLs và phễu Performance Ads đa tầng.',
      kpis: [
        { value: '3.8x', label: 'ROAS trung bình 90 ngày đầu' },
        { value: '+215%', label: 'Tăng trưởng doanh thu D2C' },
        { value: '12.4M', label: 'Lượt tiếp cận tự nhiên & trả phí' },
      ],
    },
    'kinetix-fintech': {
      client: 'Kinetix Pay',
      category: 'Performance Marketing',
      title: 'Chiến lược tăng trưởng người dùng đa kênh & tối ưu CAC thực chiến',
      image:
        'https://images.unsplash.com/photo-1556742504-16b083241fab?auto=format&fit=crop&w=1400&q=85',
      background:
        'Kinetix Pay — nền tảng thanh toán thông minh dành cho SME — mong muốn mở rộng tệp khách hàng doanh nghiệp vừa và nhỏ tại TP.HCM và Hà Nội trong quý 3.',
      challenge:
        'Chi phí thu hút một người dùng kích hoạt tài khoản (CAC) tăng 40% do cạnh tranh đấu thầu từ khóa và thông điệp quảng cáo còn mang tính kỹ thuật.',
      solution:
        'Chúng tôi xây dựng lại bộ Creative Testing Matrix theo từng ngành hàng, tích hợp Landing Page chuyển đổi cao cùng hệ thống theo dõi Attribution Real-time trên Meta, Google Search & LinkedIn.',
      kpis: [
        { value: '-34%', label: 'Giảm chi phí mỗi lượt kích hoạt (CAC)' },
        { value: '48,500+', label: 'Tài khoản SME đăng ký mới' },
        { value: '4.6x', label: 'Tỷ suất lợi nhuận trên chi phí QC' },
      ],
    },
    'aura-coffee': {
      client: 'Aura Roastery',
      category: 'Social & Content',
      title: 'Hệ sinh thái nội dung Short-Form & cộng đồng yêu cà phê đặc sản',
      image:
        'https://images.unsplash.com/photo-1512034400317-de97d7d6c3ed?auto=format&fit=crop&w=1400&q=85',
      background:
        'Aura Roastery sở hữu chuỗi 12 cửa hàng cà phê thủ công tại trung tâm và muốn chuyển hóa trải nghiệm tại điểm bán thành sức lan tỏa trên TikTok & Instagram Reels.',
      challenge:
        'Nội dung trước đây thiên về chụp ảnh sản phẩm tĩnh, tỷ lệ lưu bài và tương tác tự nhiên thấp, chưa tạo được sự gắn kết với nhóm khách hàng văn phòng sáng tạo.',
      solution:
        'Bee Agency thiết lập Studio nội dung định kỳ hàng tháng, phát triển series kể chuyện "Behind The Roast" theo ngôn ngữ điện ảnh tối giản kết hợp chiến dịch Check-in cộng đồng cuối tuần.',
      kpis: [
        { value: '18.2M', label: 'Lượt xem tự nhiên trên TikTok & Reels' },
        { value: '+140%', label: 'Lượt ghé cửa hàng từ Social' },
        { value: '8.7%', label: 'Tỷ lệ tương tác trung bình' },
      ],
    },
    'velo-mobility': {
      client: 'Velo Urban Mobility',
      category: 'Creative Production',
      title: 'Phim thương hiệu & bộ nhận diện ra mắt xe điện đô thị thế hệ mới',
      image:
        'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?auto=format&fit=crop&w=1400&q=85',
      background:
        'Velo ra mắt dòng xe đạp trợ lực điện thiết kế tối giản dành cho cư dân thành thị hiện đại và cần một chiến dịch tạo dấu ấn thị giác mạnh mẽ ngay từ ngày công bố.',
      challenge:
        'Làm sao thể hiện tính công nghệ bền vững nhưng vẫn giữ được nét tinh tế, thời trang trong một TVC/Digital Film ngắn 60 giây với ngân sách sản xuất tối ưu.',
      solution:
        'Đội ngũ Creative & Production của Bee Agency thực hiện trọn gói từ Concept, Storyboard, sản xuất Key Visual ngoài trời đến TVC 60s và cắt bản 15s tối ưu cho Digital & DOOH.',
      kpis: [
        { value: '2,400', label: 'Đơn đặt trước (Pre-order) trong 14 ngày' },
        { value: '92%', label: 'Tỷ lệ xem trọn vẹn video 15s' },
        { value: '35+', label: 'Tuyến báo chí & kênh công nghệ đưa tin' },
      ],
    },
    'nordic-living': {
      client: 'Moda Living Space',
      category: 'Branding',
      title: 'Tái thiết kế trải nghiệm thương hiệu nội thất kiến trúc đương đại',
      image:
        'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1400&q=85',
      background:
        'Moda Living Space cung cấp giải pháp nội thất may đo cho căn hộ cao cấp, cần làm mới toàn bộ hệ thống nhận diện và lookbook trực tuyến để tiếp cận giới kiến trúc sư.',
      challenge:
        'Hình ảnh cũ chưa truyền tải được sự tinh xảo của vật liệu và tỷ lệ không gian, khiến khách hàng B2B và gia chủ khó cảm nhận giá trị thương hiệu.',
      solution:
        'Xây dựng Brand Guideline chuẩn biên tập, bộ Lookbook kiến trúc theo bố cục lưới châu Âu và chiến dịch Lead Generation nhắm đúng chủ đầu tư & KTS nội thất.',
      kpis: [
        { value: '+180%', label: 'Yêu cầu tư vấn thiết kế chất lượng' },
        { value: '2.9x', label: 'Giá trị hợp đồng trung bình tăng trưởng' },
        { value: '64%', label: 'Tỷ lệ quay lại xem Lookbook số' },
      ],
    },
    'pulse-tech': {
      client: 'Pulse Workspace',
      category: 'Performance Marketing',
      title: 'Chiến dịch Omni-channel thu hút 15,000+ thành viên không gian làm việc',
      image:
        'https://images.unsplash.com/photo-1542744173-05336fcc7ad4?auto=format&fit=crop&w=1400&q=85',
      background:
        'Hệ thống Co-working Space Pulse mở rộng 3 chi nhánh mới và cần lấp đầy công suất văn phòng chia sẻ trong vòng 60 ngày.',
      challenge:
        'Tệp khách hàng mục tiêu phân mảnh giữa freelancer, startup và các team doanh nghiệp vệ tinh với hành vi tìm kiếm khác nhau.',
      solution:
        'Thiết lập phễu Lead đa điểm chạm kết hợp Google Search Intent, LinkedIn ABM và chiến dịch Retargeting động với ưu đãi tham quan trải nghiệm miễn phí.',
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
      category: 'Market Insights',
      tag: 'Market Insights',
      date: '28 Tháng 11, 2026',
      readTime: '6 phút đọc',
      featured: true,
      title: 'Kinh tế học sự chú ý (Attention Economics): Vì sao lượt hiển thị không còn là thước đo vàng?',
      excerpt:
        'Khi người tiêu dùng lướt qua hàng ngàn thông điệp mỗi ngày, chất lượng sự chú ý thực sự mới là yếu tố quyết định hiệu quả đầu tư truyền thông.',
      image:
        'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1400&q=85',
      body: [
        'Trong nhiều năm, các kế hoạch truyền thông thường xoay quanh câu hỏi: làm thế nào để mua được nhiều lượt hiển thị (impressions) nhất với chi phí thấp nhất. Tuy nhiên, dữ liệu đo lường hành vi người dùng tại Việt Nam cho thấy phần lớn quảng cáo chỉ giữ được ánh nhìn chưa đầy 0.8 giây.',
        'Tại Bee Agency, chúng tôi tiếp cận media planning theo triết lý Attention-First: đánh giá kênh và định dạng dựa trên thời gian tập trung thực tế, mức độ tương tác ngữ cảnh và khả năng gợi nhớ thương hiệu sau 7 ngày.',
        'Khi kết hợp sáng tạo tinh gọn trong 2 giây đầu tiên với phân bổ ngân sách dựa trên dữ liệu chuyển đổi thực, các nhãn hàng không chỉ giảm lãng phí ngân sách mà còn xây dựng được tài sản thương hiệu bền vững.',
      ],
    },
    {
      id: 'editorial-brand-identity',
      category: 'Case Breakdown',
      tag: 'Case Breakdown',
      date: '19 Tháng 11, 2026',
      readTime: '5 phút đọc',
      featured: false,
      title: 'Giải mã chiến dịch Solara Botanics: Khi tối giản trở thành lợi thế cạnh tranh',
      excerpt:
        'Cách chúng tôi tinh giản 70% yếu tố trang trí trên bao bì và nội dung số để tạo nên một ngôn ngữ thị giác không thể nhầm lẫn.',
      image:
        'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1200&q=85',
      body: [
        'Thị trường mỹ phẩm thường bị bão hòa bởi các thông điệp quá tải chi tiết. Khi bắt tay cùng Solara Botanics, quyết định táo bạo nhất là loại bỏ mọi chi tiết thừa để tập trung vào typography, khoảng trắng và chất liệu hình ảnh chân thực.',
        'Kết quả cho thấy tỷ lệ nhấp vào quảng cáo tăng 1.9 lần và thời gian người dùng ở lại trang sản phẩm tăng từ 42 giây lên 2 phút 15 giây.',
      ],
    },
    {
      id: 'bee-agency-studio-expansion',
      category: 'Agency News',
      tag: 'Agency News',
      date: '11 Tháng 11, 2026',
      readTime: '3 phút đọc',
      featured: false,
      title: 'Bee Agency mở rộng Creative Studio tích hợp dữ liệu tại TP. Hồ Chí Minh',
      excerpt:
        'Không gian làm việc mới kết nối trực tiếp đội ngũ Strategy, Creative Production và Performance Media dưới một mái nhà.',
      image:
        'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=85',
      body: [
        'Nhằm rút ngắn chu kỳ từ ý tưởng sáng tạo đến tối ưu hiệu suất thực tế, Bee Agency chính thức đưa vào vận hành khu vực Production & Content Lab mới ngay tại trung tâm TP.HCM.',
        'Mô hình tích hợp này cho phép các thương hiệu thử nghiệm hàng chục biến thể hình ảnh và video ngắn chỉ trong 72 giờ dựa trên phản hồi dữ liệu thực tế.',
      ],
    },
    {
      id: 'short-form-storytelling-playbook',
      category: 'Market Insights',
      tag: 'Market Insights',
      date: '02 Tháng 11, 2026',
      readTime: '7 phút đọc',
      featured: false,
      title: 'Cấu trúc kể chuyện 15 giây: Thu hút Gen Z mà không cần chạy theo trào lưu ngắn hạn',
      excerpt:
        'Những nguyên tắc giữ bản sắc thương hiệu nhất quán khi sản xuất nội dung cho TikTok, Reels và YouTube Shorts.',
      image:
        'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?auto=format&fit=crop&w=1200&q=85',
      body: [
        'Bắt trend giúp tăng view tức thời, nhưng chính cấu trúc kể chuyện có dấu ấn riêng mới tạo ra cộng đồng trung thành. Bài viết tổng hợp khung sản xuất 3 nhịp: Hook thị giác, Giá trị cốt lõi và Dấu ấn âm thanh/nhận diện.',
      ],
    },
    {
      id: 'kinetix-cac-optimization',
      category: 'Case Breakdown',
      tag: 'Case Breakdown',
      date: '24 Tháng 10, 2026',
      readTime: '5 phút đọc',
      featured: false,
      title: 'Cách Kinetix Pay cắt giảm 34% chi phí CAC nhờ tái cấu trúc Creative Testing Matrix',
      excerpt:
        'Phân tích chi tiết cách phân nhóm thông điệp theo từng chân dung chủ doanh nghiệp SME và tối ưu landing page.',
      image:
        'https://images.unsplash.com/photo-1556742504-16b083241fab?auto=format&fit=crop&w=1200&q=85',
      body: [
        'Thay vì chạy một thông điệp chung cho mọi ngành hàng, chúng tôi tách 6 kịch bản giá trị cho F&B, bán lẻ thời trang và dịch vụ B2B, giúp tăng gấp đôi tỷ lệ hoàn tất đăng ký.',
      ],
    },
    {
      id: 'creative-director-perspective',
      category: 'Agency News',
      tag: 'Agency News',
      date: '15 Tháng 10, 2026',
      readTime: '4 phút đọc',
      featured: false,
      title: 'Bàn tròn sáng tạo: Giữ tâm trí cởi mở giữa kỷ nguyên AI & tự động hóa',
      excerpt:
        'Công nghệ giúp tăng tốc quy trình sản xuất, nhưng thấu cảm văn hóa bản địa vẫn là hạt nhân không thể thay thế của người làm Marketing.',
      image:
        'https://images.unsplash.com/photo-1603201667230-bd139210db18?auto=format&fit=crop&w=1200&q=85',
      body: [
        'Đội ngũ sáng tạo tại Bee Agency chia sẻ cách ứng dụng công cụ phân tích dữ liệu và AI vào giai đoạn nghiên cứu nhanh để dành nhiều thời gian hơn cho việc tinh chỉnh cảm xúc và chiều sâu câu chuyện.',
      ],
    },
    {
      id: 'b2b-media-booking-guide',
      category: 'Market Insights',
      tag: 'Market Insights',
      date: '06 Tháng 10, 2026',
      readTime: '6 phút đọc',
      featured: false,
      title: 'Media Booking thông minh cho nhãn hàng tầm trung: Phân bổ ngân sách 70-20-10',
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
      category: 'Agency News',
      tag: 'Agency News',
      date: '22 Tháng 09, 2026',
      readTime: '3 phút đọc',
      featured: false,
      title: 'Bee Agency Workshop 2026: Đồng bộ tư duy Chiến lược & Dữ liệu cho toàn đội ngũ',
      excerpt:
        'Ba ngày làm việc chuyên sâu cùng các chuyên gia tăng trưởng để nâng chuẩn quy trình vận hành chiến dịch đa kênh.',
      image:
        'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=85',
      body: [
        'Mỗi thành viên dù ở bộ phận sáng tạo hay media đều cùng ngồi lại trên một bảng số liệu chung để hiểu tác động thực sự của từng ý tưởng lên doanh thu của khách hàng.',
      ],
    },
    {
      id: 'omni-channel-measurement',
      category: 'Case Breakdown',
      tag: 'Case Breakdown',
      date: '10 Tháng 09, 2026',
      readTime: '5 phút đọc',
      featured: false,
      title: 'Đo lường đa điểm chạm cho ngành Bán lẻ & Không gian trải nghiệm',
      excerpt:
        'Kết nối dữ liệu quảng cáo trực tuyến với lưu lượng khách đến showroom thông qua mã ưu đãi và QR động.',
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
     3. Case Study Modal & Projects Page Filter
     ------------------------------------------------------------------------ */
  function initCaseStudyModal() {
    const modalEl = document.getElementById('caseStudyModal');
    if (!modalEl || typeof bootstrap === 'undefined') return;

    const bsModal = new bootstrap.Modal(modalEl);

    document.addEventListener('click', (event) => {
      const card = event.target.closest('[data-project-id]');
      if (!card) return;

      const id = card.getAttribute('data-project-id');
      const data = CASE_STUDIES[id];
      if (!data) return;

      const setEl = (sel, text) => {
        const el = modalEl.querySelector(sel);
        if (el) el.textContent = text;
      };

      setEl('[data-cs-client]', data.client);
      setEl('[data-cs-category]', data.category);
      setEl('[data-cs-title]', data.title);
      setEl('[data-cs-background]', data.background);
      setEl('[data-cs-challenge]', data.challenge);
      setEl('[data-cs-solution]', data.solution);

      const img = modalEl.querySelector('[data-cs-image]');
      if (img) {
        img.src = data.image;
        img.alt = data.title;
      }

      const kpiContainer = modalEl.querySelector('[data-cs-kpis]');
      if (kpiContainer) {
        kpiContainer.innerHTML = data.kpis
          .map(
            (kpi) => `
            <div class="col-md-4">
              <div class="modal-kpi-box h-100">
                <div class="modal-kpi-value">${kpi.value}</div>
                <div class="modal-kpi-label">${kpi.label}</div>
              </div>
            </div>
          `
          )
          .join('');
      }

      bsModal.show();
    });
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
     5. News Filter, Pagination & Article Reader Modal (news.html)
     ------------------------------------------------------------------------ */
  function initNewsController() {
    const grid = document.getElementById('newsGrid');
    const pagination = document.getElementById('newsPagination');
    const filterBar = document.querySelector('[data-news-filter]');
    const articleModalEl = document.getElementById('articleModal');

    let activeCategory = 'all';
    let currentPage = 1;
    const perPage = 6;

    const openArticleModal = (articleId) => {
      if (!articleModalEl || typeof bootstrap === 'undefined') return;
      const article = NEWS_ARTICLES.find((a) => a.id === articleId);
      if (!article) return;

      const modal = bootstrap.Modal.getOrCreateInstance(articleModalEl);
      const setTxt = (sel, val) => {
        const el = articleModalEl.querySelector(sel);
        if (el) el.textContent = val;
      };

      setTxt('[data-art-tag]', article.tag);
      setTxt('[data-art-date]', article.date);
      setTxt('[data-art-title]', article.title);

      const img = articleModalEl.querySelector('[data-art-image]');
      if (img) {
        img.src = article.image;
        img.alt = article.title;
      }

      const bodyEl = articleModalEl.querySelector('[data-art-body]');
      if (bodyEl) {
        bodyEl.innerHTML = article.body.map((p) => `<p>${p}</p>`).join('');
      }

      modal.show();
    };

    document.addEventListener('click', (event) => {
      const trigger = event.target.closest('[data-article-id]');
      if (trigger) {
        openArticleModal(trigger.getAttribute('data-article-id'));
      }
    });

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
          (item) => `
          <article class="article-card filter-item" data-article-id="${item.id}" data-cursor="explore">
            <div class="article-card-media">
              <!-- [IMAGE PLACEHOLDER]: Replace with actual article cover image -->
              <img src="${item.image}" alt="${item.title}" loading="lazy">
            </div>
            <div class="article-meta-line">
              <span>${item.date}</span>
            </div>
            <h3 class="article-card-title">${item.title}</h3>
            <p class="article-card-excerpt">${item.excerpt}</p>
            <span class="article-read-more">
              Đọc bài viết
              <span aria-hidden="true">→</span>
            </span>
          </article>
        `
        )
        .join('');

      let paginationHtml = `
        <button type="button" class="page-num-btn" data-page="${currentPage - 1}" ${
        currentPage === 1 ? 'disabled' : ''
      } aria-label="Trang trước">←</button>
      `;

      for (let i = 1; i <= totalPages; i += 1) {
        paginationHtml += `
          <button type="button" class="page-num-btn ${
            i === currentPage ? 'is-active' : ''
          }" data-page="${i}">${i}</button>
        `;
      }

      paginationHtml += `
        <button type="button" class="page-num-btn" data-page="${currentPage + 1}" ${
        currentPage === totalPages ? 'disabled' : ''
      } aria-label="Trang sau">→</button>
      `;

      pagination.innerHTML = paginationHtml;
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
     Initialize Core Site Scripts
     ------------------------------------------------------------------------ */
  document.addEventListener('DOMContentLoaded', () => {
    initStickyHeader();
    initMobileDrawer();
    initCaseStudyModal();
    initSmoothFilterGroup('[data-filter-bar]', '[data-filter-count]');
    initServicesAccordion();
    initNewsController();
    initFormsAndModals();
  });
})();

