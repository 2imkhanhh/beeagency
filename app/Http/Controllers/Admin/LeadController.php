<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationRequest;
use App\Models\JobApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadController extends Controller
{
    public function consultations(Request $request): Response
    {
        $status = $request->query('status', 'all');

        $query = ConsultationRequest::query()->latest();
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        return Inertia::render('Admin/Leads/Consultations', [
            'consultations' => $query->paginate(15)->withQueryString(),
            'activeStatus' => $status,
        ]);
    }

    public function updateConsultation(Request $request, ConsultationRequest $consultation): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,contacted,in_progress,closed'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        $consultation->update($data);

        return back()->with('success', 'Đã cập nhật trạng thái yêu cầu tư vấn.');
    }

    public function destroyConsultation(ConsultationRequest $consultation): RedirectResponse
    {
        $consultation->delete();

        return back()->with('success', 'Đã xóa yêu cầu tư vấn.');
    }

    public function applications(Request $request): Response
    {
        $status = $request->query('status', 'all');

        $query = JobApplication::with('jobPosting')->latest();
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        return Inertia::render('Admin/Leads/Applications', [
            'applications' => $query->paginate(15)->withQueryString(),
            'activeStatus' => $status,
        ]);
    }

    public function updateApplication(Request $request, JobApplication $application): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,reviewing,interview,accepted,rejected'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        $application->update($data);

        return back()->with('success', 'Đã cập nhật trạng thái hồ sơ ứng viên.');
    }

    public function downloadCv(JobApplication $application): StreamedResponse
    {
        if (! $application->cv_path || ! Storage::disk('local')->exists($application->cv_path)) {
            abort(404);
        }

        $filename = $application->cv_original_name ?: 'cv.pdf';

        return Storage::disk('local')->response($application->cv_path, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function destroyApplication(JobApplication $application): RedirectResponse
    {
        if ($application->cv_path && Storage::disk('local')->exists($application->cv_path)) {
            Storage::disk('local')->delete($application->cv_path);
        }

        $application->delete();

        return back()->with('success', 'Đã xóa hồ sơ ứng viên.');
    }
}

