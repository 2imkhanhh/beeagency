<?php

namespace App\Http\Middleware;

use App\Models\ConsultationRequest;
use App\Models\JobApplication;
use App\Services\SiteContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * @var string
     */
    protected $rootView = 'admin';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $siteContent = app(SiteContentService::class);

        $badges = [
            'consultations' => 0,
            'applications' => 0,
        ];

        if ($user && $user->isAdmin()) {
            if (Schema::hasTable('consultation_requests')) {
                $badges['consultations'] = ConsultationRequest::where('status', 'new')->count();
            }
            if (Schema::hasTable('job_applications')) {
                $badges['applications'] = JobApplication::where('status', 'new')->count();
            }
        }

        return [
            ...parent::share($request),
            'appName' => config('app.name', 'Bee Agency'),
            'siteBrand' => [
                'main' => $siteContent->setting('brand_main', 'Bee'),
                'accent' => $siteContent->setting('brand_accent', 'Agency'),
                'logo' => $siteContent->setting('site_logo', '/assets/images/logo.jpg'),
            ],
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'badges' => $badges,
        ];
    }
}
