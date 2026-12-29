<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\ConsultationRequest;
use App\Models\JobApplication;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BeeAgencyCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_all_public_pages_render_with_seeded_database_content(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Biến sự chú ý')
            ->assertSee('Solara Botanics')
            ->assertSee('Đối tác &amp; Thương hiệu đồng hành', false)
            ->assertSee('Logo Solara Botanics')
            ->assertSee('youtube.com/embed/IqrlWBKqAqc')
            ->assertDontSee('ticker-band');
        $this->get('/ve-chung-toi')->assertOk()->assertSee('Tư duy tổ ong:')->assertSee('Minh Thư Nguyễn');
        $this->get('/du-an')->assertOk()->assertSee('Những chiến dịch')->assertSee('Solara Botanics');
        $this->get('/du-an/solara-skincare')->assertOk()->assertSee('Tái định vị thương hiệu mỹ phẩm thuần chay cho thế hệ Gen Z');
        $this->get('/dich-vu')->assertOk()->assertSee('Giải pháp tích hợp')->assertSee('Chiến lược &amp; Nhận diện Thương hiệu', false);
        $this->get('/tin-tuc')->assertOk()->assertSee('Kinh tế học sự chú ý');
        $this->get('/tin-tuc/attention-economics-2026')->assertOk()->assertSee('Kinh tế học sự chú ý');
        $this->get('/tuyen-dung')->assertOk()->assertSee('Trưởng phòng Chiến lược Thương hiệu');
    }

    public function test_public_consultation_and_job_application_forms_save_to_database(): void
    {
        $consultRes = $this->postJson('/lien-he-tu-van', [
            'name' => 'Nguyễn Văn An',
            'company' => 'An Corp',
            'email' => 'an@ancorp.vn',
            'phone' => '0901234567',
            'service_interest' => 'Quảng cáo Hiệu suất',
            'brief' => 'Tăng doanh thu quý 1.',
            'source_page' => '/',
        ]);

        $consultRes->assertCreated();
        $this->assertDatabaseHas('consultation_requests', [
            'email' => 'an@ancorp.vn',
            'phone' => '0901234567',
            'company' => 'An Corp',
            'status' => 'new',
        ]);

        $applyRes = $this->postJson('/tuyen-dung/ung-tuyen', [
            'role_title' => 'Trưởng phòng Chiến lược Thương hiệu',
            'name' => 'Lê Minh',
            'email' => 'minh@example.com',
            'phone' => '0909123456',
            'portfolio_url' => 'https://behance.net/leminh',
            'message' => 'Rất mong được hợp tác.',
        ]);

        $applyRes->assertCreated();
        $this->assertDatabaseHas('job_applications', [
            'email' => 'minh@example.com',
            'role_title' => 'Trưởng phòng Chiến lược Thương hiệu',
            'status' => 'new',
        ]);

        // Also allow submitting PDF CV file without portfolio_url
        Storage::fake('local');
        $pdfRes = $this->post('/tuyen-dung/ung-tuyen', [
            'role_title' => 'Trưởng phòng Chiến lược Thương hiệu',
            'name' => 'Trần PDF',
            'email' => 'pdf@example.com',
            'phone' => '0908889999',
            'cv_file' => UploadedFile::fake()->createWithContent('cv-tran.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF"),
        ], ['Accept' => 'application/json']);

        $pdfRes->assertCreated();
        $app = JobApplication::where('email', 'pdf@example.com')->firstOrFail();
        $this->assertNotNull($app->cv_path);
        Storage::disk('local')->assertExists($app->cv_path);

        // Guest cannot access uploaded CV, authenticated admin can
        $this->get("/admin/applications/{$app->id}/cv")->assertRedirect('/admin/login');
        $admin = User::where('email', 'admin@beeagency.vn')->firstOrFail();
        $this->actingAs($admin)->get("/admin/applications/{$app->id}/cv")->assertOk();
    }

    public function test_admin_routes_require_authentication_and_admin_can_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/pages')->assertRedirect('/admin/login');

        $loginRes = $this->post('/admin/login', [
            'email' => 'admin@beeagency.vn',
            'password' => 'BeeAdmin@2026',
        ]);

        $loginRes->assertRedirect('/admin');
        $this->get('/admin')->assertOk();
    }

    public function test_admin_can_edit_pages_settings_projects_articles_services_and_reflect_on_public(): void
    {
        $admin = User::where('email', 'admin@beeagency.vn')->firstOrFail();
        $this->actingAs($admin);

        // 1. Edit Home Page Hero & Manifesto
        $this->put('/admin/pages/home', [
            'seo_title' => 'Bee Agency Updated SEO',
            'seo_description' => 'Updated meta description',
            'hero_lines' => ['Dòng một mới', 'Dòng hai [[nổi bật]]', 'Dòng ba mới'],
            'hero_description' => 'Mô tả hero đã cập nhật từ admin.',
            'sections' => [
                'hero_primary_cta' => 'Nút CTA Mới',
                'hero_primary_cta_url' => '/dich-vu',
                'hero_secondary_cta' => 'Xem Case Study',
                'hero_secondary_cta_url' => '/tin-tuc',
                'manifesto_eyebrow' => 'Tuyên ngôn mới',
                'manifesto_text' => 'Nội dung [[tuyên ngôn mới]] cho Bee.',
                'projects_eyebrow' => 'Dự án nổi bật',
                'projects_cta' => 'Xem tất cả',
                'services_eyebrow' => 'Năng lực',
                'services_cta' => 'Chi tiết',
                'partners_eyebrow' => 'Đối tác chiến lược mới',
                'news_eyebrow' => 'Tin mới',
                'news_cta' => 'Đọc thêm',
                'video_eyebrow' => 'TVC mới',
                'video_url' => 'https://youtu.be/dQw4w9WgXcQ',
            ],
        ])->assertRedirect();

        $this->get('/')->assertOk()
            ->assertSee('Bee Agency Updated SEO')
            ->assertSee('Dòng một mới')
            ->assertSee('Mô tả hero đã cập nhật từ admin.')
            ->assertSee('href="/dich-vu"', false)
            ->assertSee('href="/tin-tuc"', false)
            ->assertSee('Đối tác chiến lược mới')
            ->assertSee('youtube.com/embed/dQw4w9WgXcQ');

        // 2. Edit Global Settings (Footer contact & Prefooter)
        $this->put('/admin/settings', [
            'settings' => [
                'contact_email' => 'contact@beeagency.vn',
                'prefooter_headline' => 'Hợp tác cùng [[Bee Team]].',
            ],
        ])->assertRedirect();

        $this->get('/')->assertOk()->assertSee('contact@beeagency.vn')->assertSee('Bee Team');

        // 3. Create & View New Project
        $this->post('/admin/projects', [
            'client' => 'Nova Brand',
            'title' => 'Chiến dịch Nova 2027',
            'slug' => 'nova-brand-2027',
            'summary' => 'Tóm tắt chiến dịch Nova.',
            'background' => 'Bối cảnh Nova.',
            'challenge' => 'Thách thức Nova.',
            'solution' => 'Giải pháp Nova.',
            'is_published' => true,
            'is_featured' => true,
            'sort_order' => 1,
            'featured_order' => 1,
        ])->assertRedirect('/admin/projects');

        $this->assertDatabaseHas('projects', ['slug' => 'nova-brand-2027']);
        $this->get('/du-an/nova-brand-2027')->assertOk()->assertSee('Chiến dịch Nova 2027');

        // 4. Create & View New Article
        $cat = ArticleCategory::first();
        $this->post('/admin/articles', [
            'category_id' => $cat?->id,
            'title' => 'Bài viết kiểm thử CMS',
            'slug' => 'bai-viet-kiem-thu-cms',
            'excerpt' => 'Tóm tắt bài viết.',
            'content' => '<p>Nội dung HTML chi tiết.</p>',
            'is_published' => true,
            'is_featured' => true,
        ])->assertRedirect('/admin/articles');

        $this->get('/tin-tuc/bai-viet-kiem-thu-cms')->assertOk()->assertSee('Bài viết kiểm thử CMS');

        // 5. Update Service & Lead Status
        $service = Service::firstOrFail();
        $this->put("/admin/services/{$service->id}", [
            'number_label' => '01',
            'slug' => $service->slug,
            'title' => 'Dịch vụ Đã Chỉnh Sửa',
            'description' => 'Mô tả dịch vụ mới.',
            'is_active' => true,
            'show_on_home' => true,
            'show_in_consult_modal' => true,
            'sort_order' => 1,
        ])->assertRedirect();

        $this->get('/dich-vu')->assertOk()->assertSee('Dịch vụ Đã Chỉnh Sửa');

        $lead = ConsultationRequest::create([
            'name' => 'Lead Test',
            'company' => 'Lead Co',
            'email' => 'lead@test.vn',
            'brief' => 'Test brief',
            'status' => 'new',
        ]);
        $this->put("/admin/consultations/{$lead->id}", [
            'status' => 'contacted',
            'admin_notes' => 'Đã gọi điện.',
        ])->assertRedirect();
        $this->assertDatabaseHas('consultation_requests', ['id' => $lead->id, 'status' => 'contacted']);

        // 6. Media Upload (valid 1x1 PNG without requiring GD extension) & Video Upload
        Storage::fake('public');
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $uploadRes = $this->postJson('/admin/media/upload', [
            'file' => UploadedFile::fake()->createWithContent('banner.png', $pngBytes),
            'folder' => 'heroes',
        ]);
        $uploadRes->assertOk()->assertJsonStructure(['path', 'url']);

        $videoUploadRes = $this->postJson('/admin/media/upload-video', [
            'file' => UploadedFile::fake()->create('showreel.mp4', 1024, 'video/mp4'),
            'folder' => 'home',
        ]);
        $videoUploadRes->assertOk()->assertJsonStructure(['path', 'url']);
        $uploadedVideoPath = $videoUploadRes->json('path');
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $uploadedVideoPath));

        $this->put('/admin/pages/home', [
            'hero_lines' => ['Biến sự chú ý', 'thành [[tăng trưởng]]', 'bền vững.'],
            'sections' => [
                'video_eyebrow' => 'TVC nội bộ',
                'video_url' => $uploadedVideoPath,
            ],
        ])->assertRedirect();

        $this->get('/')->assertOk()
            ->assertSee('src="' . $uploadedVideoPath . '"', false);
    }
}

