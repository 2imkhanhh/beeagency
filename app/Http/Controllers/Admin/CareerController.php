<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerBenefit;
use App\Models\Department;
use App\Models\JobPosting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CareerController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Careers/Index', [
            'benefits' => CareerBenefit::query()->orderBy('sort_order')->orderBy('id')->get(),
            'departments' => Department::query()->orderBy('sort_order')->orderBy('id')->get(),
            'jobs' => JobPosting::with('department')->orderBy('sort_order')->orderByDesc('id')->get(),
        ]);
    }

    public function storeBenefit(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'number_label' => ['required', 'string', 'max:16'],
            'title' => ['required', 'string', 'max:191'],
            'description' => ['required', 'string'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        CareerBenefit::create($data);

        return back()->with('success', 'Đã thêm quyền lợi.');
    }

    public function updateBenefit(Request $request, CareerBenefit $benefit): RedirectResponse
    {
        $data = $request->validate([
            'number_label' => ['required', 'string', 'max:16'],
            'title' => ['required', 'string', 'max:191'],
            'description' => ['required', 'string'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        $benefit->update($data);

        return back()->with('success', 'Đã cập nhật quyền lợi.');
    }

    public function destroyBenefit(CareerBenefit $benefit): RedirectResponse
    {
        $benefit->delete();

        return back()->with('success', 'Đã xóa quyền lợi.');
    }

    public function storeDepartment(Request $request): RedirectResponse
    {
        $slug = Str::slug($request->input('slug') ?: $request->input('name'));
        $request->merge(['slug' => $slug]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:128'],
            'slug' => ['required', 'string', 'max:128', 'unique:departments,slug'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        Department::create($data);

        return back()->with('success', 'Đã thêm phòng ban.');
    }

    public function updateDepartment(Request $request, Department $department): RedirectResponse
    {
        $slug = Str::slug($request->input('slug') ?: $request->input('name'));
        $request->merge(['slug' => $slug]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:128'],
            'slug' => ['required', 'string', 'max:128', Rule::unique('departments', 'slug')->ignore($department->id)],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        $department->update($data);

        return back()->with('success', 'Đã cập nhật phòng ban.');
    }

    public function destroyDepartment(Department $department): RedirectResponse
    {
        $department->delete();

        return back()->with('success', 'Đã xóa phòng ban.');
    }

    public function storeJob(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'department_id' => ['nullable', 'exists:departments,id'],
            'title' => ['required', 'string', 'max:255'],
            'meta_summary' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        JobPosting::create($data);

        return back()->with('success', 'Đã thêm vị trí tuyển dụng.');
    }

    public function updateJob(Request $request, JobPosting $job): RedirectResponse
    {
        $data = $request->validate([
            'department_id' => ['nullable', 'exists:departments,id'],
            'title' => ['required', 'string', 'max:255'],
            'meta_summary' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        $job->update($data);

        return back()->with('success', 'Đã cập nhật vị trí tuyển dụng.');
    }

    public function destroyJob(JobPosting $job): RedirectResponse
    {
        $job->delete();

        return back()->with('success', 'Đã xóa vị trí tuyển dụng.');
    }
}

