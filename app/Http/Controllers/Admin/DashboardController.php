<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ConsultationRequest;
use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                ['label' => 'Dự án đang hiển thị', 'value' => Project::where('is_published', true)->count(), 'total' => Project::count(), 'href' => '/admin/projects'],
                ['label' => 'Bài viết tin tức', 'value' => Article::where('is_published', true)->count(), 'total' => Article::count(), 'href' => '/admin/articles'],
                ['label' => 'Dịch vụ cốt lõi', 'value' => Service::where('is_active', true)->count(), 'total' => Service::count(), 'href' => '/admin/services'],
                ['label' => 'Vị trí tuyển dụng', 'value' => JobPosting::where('is_active', true)->count(), 'total' => JobPosting::count(), 'href' => '/admin/careers'],
                ['label' => 'Yêu cầu tư vấn mới', 'value' => ConsultationRequest::where('status', 'new')->count(), 'total' => ConsultationRequest::count(), 'href' => '/admin/consultations'],
                ['label' => 'Hồ sơ ứng tuyển mới', 'value' => JobApplication::where('status', 'new')->count(), 'total' => JobApplication::count(), 'href' => '/admin/applications'],
                ['label' => 'Thành viên lãnh đạo', 'value' => TeamMember::where('is_active', true)->count(), 'total' => TeamMember::count(), 'href' => '/admin/pages?page=about'],
                ['label' => 'Đối tác đồng hành', 'value' => Partner::where('is_active', true)->count(), 'total' => Partner::count(), 'href' => '/admin/pages?page=about'],
            ],
            'recentConsultations' => ConsultationRequest::latest()->take(5)->get(),
            'recentApplications' => JobApplication::latest()->take(5)->get(),
        ]);
    }
}
