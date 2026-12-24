<?php

namespace App\Http\Controllers;

use App\Models\ConsultationRequest;
use App\Models\JobApplication;
use App\Models\JobPosting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FormController extends Controller
{
    public function submitConsultation(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'company' => ['required', 'string', 'max:191'],
            'email' => ['required', 'email', 'max:191'],
            'phone' => ['required', 'string', 'max:64'],
            'service_interest' => ['nullable', 'string', 'max:191'],
            'brief' => ['required', 'string', 'max:5000'],
            'source_page' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'company.required' => 'Vui lòng nhập tên thương hiệu hoặc công ty.',
            'email.required' => 'Vui lòng nhập email công việc.',
            'email.email' => 'Email không đúng định dạng.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'brief.required' => 'Vui lòng chia sẻ ngắn gọn mục tiêu chiến dịch.',
        ]);

        ConsultationRequest::create($data + [
            'status' => 'new',
        ]);

        return response()->json([
            'message' => 'Đã tiếp nhận yêu cầu tư vấn.',
        ], 201);
    }

    public function submitApplication(Request $request): JsonResponse
    {
        $data = $request->validate([
            'job_posting_id' => ['nullable', 'integer', 'exists:job_postings,id'],
            'role_title' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'email', 'max:191'],
            'phone' => ['required', 'string', 'max:64'],
            'portfolio_url' => ['nullable', 'url', 'max:500', 'required_without:cv_file'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240', 'required_without:portfolio_url'],
            'message' => ['nullable', 'string', 'max:5000'],
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email liên hệ.',
            'email.email' => 'Email không đúng định dạng.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'portfolio_url.required_without' => 'Vui lòng tải lên tệp CV (PDF) hoặc cung cấp đường dẫn Portfolio/CV.',
            'portfolio_url.url' => 'Đường dẫn Portfolio/CV phải là URL hợp lệ (https://...).',
            'cv_file.required_without' => 'Vui lòng tải lên tệp CV (PDF) hoặc cung cấp đường dẫn Portfolio/CV.',
            'cv_file.mimes' => 'Tệp hồ sơ năng lực / CV chỉ hỗ trợ định dạng PDF.',
            'cv_file.max' => 'Dung lượng tệp PDF tối đa là 10MB.',
        ]);

        unset($data['cv_file']);

        if ($request->hasFile('cv_file')) {
            $file = $request->file('cv_file');
            $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'cv';
            $filename = $baseName . '-' . Str::random(6) . '.pdf';
            $data['cv_path'] = $file->storeAs('cv-applications/' . date('Y/m'), $filename, 'local');
            $data['cv_original_name'] = $file->getClientOriginalName();
        }

        if (empty($data['job_posting_id'])) {
            $matchedJob = JobPosting::query()->where('title', $data['role_title'])->first();
            $data['job_posting_id'] = $matchedJob?->id;
        }

        JobApplication::create($data + [
            'status' => 'new',
        ]);

        return response()->json([
            'message' => 'Đã tiếp nhận hồ sơ ứng tuyển.',
        ], 201);
    }
}

